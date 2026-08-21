<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <div class="col-md-12">
                    <div class="form-group row">
                        <div class="col-md-4">
                            <label for="i_bagian">Bagian Pembuat</label>
                            <select name="i_bagian" required="" id="i_bagian" class="form-control select2" readonly>
                                <option value="<?= $data_header->i_bagian; ?>" selected><?= $data_header->e_bagian_name; ?></option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="i_document">Nomor Dokumen</label>
                            <input type="hidden" name="id" id="id">
                            <input type="text" id="i_document" required="" name="i_document" class="form-control input-sm" value="<?= $data_header->i_document; ?>" readonly>
                        </div>
                        <div class="col-md-4">
                            <label for="d_document">Tanggal Dokumen</label>
                            <input type="text" id="d_document" required="" name="d_document" class="form-control input-sm date" value="<?= $data_header->d_document; ?>" readonly>
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="col-md-3">
                            <label for="id_product_wip">Kode Barang</label>
                            <select name="id_product_wip" id="id_product_wip" class="form-control select2" readonly>
                                <option value="<?= $data_header->id_product_wip; ?>" selected>
                                    <?= $data_header->i_product_wip . ' - ' . $data_header->e_product_wipname . ' - ' . $data_header->e_color_name, ' - ' . $data_header->e_size_name ?>
                                </option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="id_material">Material</label>
                            <select name="id_material" id="id_material" class="form-control select2" readonly>
                                <option value="<?= $data_header->id_material; ?>" selected>
                                    <?= $data_header->i_material . ' - ' . $data_header->e_material_name; ?>
                                </option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="bagian">Panel</label>
                            <select name="bagian" id="bagian" class="form-control select2" readonly>
                                <option value="<?= $data_header->bagian; ?>" selected><?= $data_header->bagian; ?></option>
                            </select>
                            <input type="hidden" name="i_panel" id="i_panel" value="<?= $data_header->i_panel ?>" />
                        </div>
                        <div class="col-md-1">
                            <label for="bagian">Marker</label>
                            <select name="id_marker" id="id_marker" class="form-control select2" readonly>
                                <option value="<?= $data_header->id_marker; ?>" selected><?= $data_header->e_marker_name; ?></option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="col-md-3">
                            <div class="row">
                                <label class="col-md-6 d-none">Stok</label>
                                <label class="col-md-12">Jumlah Asal</label>
                                <div class="col-sm-6 d-none">
                                    <input type="text" id="n_stok" required="" name="n_stok" class="form-control input-sm" value="" readonly>
                                </div>
                                <div class="col-sm-12">
                                    <input type="text" id="n_quantity" required="" name="n_quantity" class="form-control input-sm" value="<?= $data_header->n_quantity ?>" autocomplete="off" readonly>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row">                                         
                        <div class="col-md-6">
                            <label for="e_remark">Keterangan</label>
                            <textarea name="e_remark" id="e_remark" rows="4" class="form-control input-sm" placeholder="Isi Keterangan Jika Ada" readonly><?= $data_header->e_remark ?></textarea>
                        </div>                                            
                    </div>

                    <hr/>

                    <div class="form-group row">
                        <div class="col-md-12">
                            <label>Dokumen Lampiran (PDF)</label>
                            
                            <div class="mt-2">
                                <?php 
                                // 1. Cek apakah field file path tidak kosong di database
                                if (!empty($data_header->e_file_path)) { 
                                    
                                    // 2. Susun URL menuju lokasi file. 
                                    // Sesuaikan 'assets/pdf/' dengan folder tempat kamu menyimpan file saat proses upload di controller
                                    $file_url = base_url('import/panel_konversi/' . $data_header->e_file_path);
                                ?>
                                    
                                    <iframe 
                                        src="<?= $file_url; ?>" 
                                        style="border:1px solid #ddd; height: 400px; width: 100%;"
                                        title="Preview PDF">
                                    </iframe>
    
                                    <div class="mt-2">
                                        <a href="<?= $file_url; ?>" target="_blank" class="btn btn-block btn-secondary btn-sm">
                                            <i class="fa fa-external-link"></i> Buka Fullscreen / Unduh
                                        </a>
                                    </div>
    
                                <?php } else { ?>
                                    
                                    <div class="alert alert-warning mt-2">
                                        <i class="fa fa-info-circle"></i> Tidak ada file lampiran PDF pada dokumen ini.
                                    </div>
    
                                <?php } ?>
                            </div>
                        </div>                        
                    </div>
                    
                    <div class="row">
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick="show('<?= $folder; ?>/cform/index/<?= $dfrom . "/" . $dto; ?>','#main')"> <i class="fa fa-arrow-circle-left mr-2 fa-lg"></i>Kembali</button>
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-warning btn-block btn-sm" onclick="statuschange('<?= $folder . "','" . $id; ?>','1','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-pencil-square-o mr-2 fa-lg"></i>Change Requested</button>
                        </div>
                        <div class="col-sm-3">
                            <button type="button" class="btn btn-danger btn-block btn-sm" onclick="statuschange('<?= $folder . "','" . $id; ?>','4','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-times mr-2 fa-lg"></i>Reject</button>
                        </div>
                        <div class="col-sm-3">
                            <button type="button" id="approve" class="btn btn-success btn-block btn-sm" onclick="statuschange('<?= $folder . "','" . $id; ?>','6','<?= $dfrom . "','" . $dto; ?>');"> <i class="fa fa-check-square-o mr-2 fa-lg"></i>Approve</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="white-box" id="detail">
    <div class="row">
        <div class="col-sm-2">
            <h3 class="box-title m-b-0 ml-1">Detail Barang</h3>
        </div>
        <div class="col-sm-12">
            <div class="table-responsive">
                <table id="tabledatax" class="table color-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th class="text-center bg-success text-white" style="width: 3%;">No</th>
                            <th class="text-center bg-success text-white" style="width: 25%;">Kode Barang</th>
                            <th class="text-center bg-success text-white" style="width: 25%;">Material</th>
                            <th class="text-center bg-success text-white" style="width: 25%;">Panel</th>
                            <th class="text-center bg-success text-white" style="width: 10%;">Marker</th>
                            <th class="text-center bg-success text-white" style="width: 10%;">Jumlah Konversi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (@$data_detail as $index => $row) { ?>
                            <tr>
                                <td class="text-center"><?= $index + 1 ?></td>
                                <td><?= "$row->i_product_wip - $row->e_product_wipname - $row->e_color_name - $row->e_size_name" ?></td>
                                <td><?= "$row->i_material - $row->e_material_name" ?></td>
                                <td><?= "$row->bagian" ?></td>
                                <td><?= "$row->e_marker_name" ?></td>
                                <td class="text-center"><?= $row->n_quantity ?></td>                                
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</form>

<script>
    $(document).ready(function() {
        $('.select2').select2();
        showCalendar3('.date', 0, 0, <?= date_closing($folder) ?>);

       // select2 readonly
        $('.select2[readonly]').each(function() {
            const t = $(this);
            t.on('select2:open', function(e) {
                $(this).select2('close');
                return false;
            })

            // styling
            const container = t.next('.select2-container').find('.select2-selection');
            container.css({
                color: '#565656',
                backgroundColor: '#f5f5f5',
                cursor: 'not-allowed',
                pointerEvents: 'none', // makes it truly unclickable
                border: '1px solid rgb(86, 86, 86, .25)'
            });
        })

    });

    
</script>