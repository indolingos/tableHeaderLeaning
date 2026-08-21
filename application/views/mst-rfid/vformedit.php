<?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/update'), 'update' => '#pesan', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-pencil"></i> &nbsp; <?= $title; ?> <a href="#" onclick="show('<?= $folder; ?>/cform/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <div id="pesan"></div>
                <input type="hidden" id="id" name="id" value="<?= $data->id_rfid_mapping ?>" readonly>
                <div class="col-md-12">
                    <div class="form-group row">
                        <label class="col-md-3">Kode Barang</label>
                        <label class="col-md-3">Nama Barang</label>
                        <label class="col-md-3">Nama Motif/Warna</label>
                        <label class="col-md-3">Sizes</label>
                        <div class="col-sm-3">
                            <input type="text" id="iproductbase" name="iproductbase" class="form-control input-sm" value="<?= $data->i_product_base ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" name="eproductbasename" id="eproductbasename" class="form-control input-sm" placeholder="Nama Barang Jadi" required="" value="<?= $data->e_product_basename; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="text" id="e_color_name" name="e_color_name" class="form-control input-sm" value="<?= $data->e_color_name; ?>" readonly>
                        </div>
                        <div class="col-sm-3">
                            <input type="hidden" name="id_size_old" id="id_size_old" value="<?= $data->id_size ?>" />
                            <select name="id_size" id="id_size" class="form-control input-sm select2" readonly disabled>
                                <option value="<?= $data->id_size; ?>" selected><?= $data->e_size_name ?></option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3">Keterangan</label>
                        <label class="col-md-9"></label>
                        <div class="col-sm-3">
                            <textarea name="e_remark" id="e_remark" class="form-control" rows="2" readonly><?= $data->e_remark_scan ?></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-sm-6">
                            <button type="button" class="btn btn-inverse btn-block btn-sm" onclick='show("<?= $folder; ?>/cform","#main")'><i class="fa fa-lg fa-arrow-circle-left mr-2"></i>Kembali</button>
                        </div>
                        <div class="col-sm-6">
                            <button type="submit" class="btn btn-success btn-block btn-sm"><i class="fa fa-save fa-lg mr-2"></i>Update</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="white-box" id="detail">
    <div class="row">
        <div class="col-sm-11">
            <h3 class="box-title m-b-0">Item RFID</h3>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="table-responsive">
                <table id="tabledatax" class="table color-table success-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                    <thead>
                        <tr>
                            <th style="width: 3%;">No</th>
                            <th style="width: auto;">Kode RFID</th>
                            <th style="width: 16%; text-align: center">Status Pakai</th>
                            <th style="width: 16%; text-align: center">Status Aktif</th>
                            <!-- <th style="width: 16%;">Aksi</th> -->
                        </tr>
                    </thead>
                    <tbody>
                        <?php $index = 0; ?>
                        <?php foreach (@$detail->result() as $row) { ?>
                            <tr>
                                <td class="text-center"><span><?= $index + 1 ?></span></td>
                                <td>
                                    <input type="text" class="form-control input-sm" name="item[<?= $index ?>][i_rfid]" value="<?= $row->i_rfid ?>" readonly>
                                </td>
                                <td style="text-align: center;">
                                    <?php $is_f_use = ($row->f_use == 't') ? 'checked' : ''; ?>
                                    <input type="checkbox" readonly <?= $is_f_use ?> disabled>
                                </td>
                                <td style="text-align: center;">
                                    <?php $is_f_status = ($row->f_status == 't') ? 'checked' : ''; ?>
                                    <?php $is_disabled = ($row->f_use == 't') ? 'disabled' : ''; ?>
                                    <input type="hidden" name="item[<?= $index ?>][f_status]" value="<?= $row->f_status ?>">
                                    <input type="checkbox" id="item_<?= $index ?>" <?= $is_f_status ?> <?= $is_disabled ?>>
                                </td>
                            </tr>
                        <?php $index++;
                        } ?>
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
        showCalendar('.date');

        $('#idivisi').select2({
            placeholder: 'Pilih Divisi',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/getdivisi'); ?>',
                dataType: 'json',
                delay: 250,
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: true
            }
        });

        $('#igroupbrg').select2({
            placeholder: 'Pilih Group Barang',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/getgroup'); ?>',
                dataType: 'json',
                delay: 250,
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: true
            }
        });

        $('#ikelompok').select2({
            placeholder: 'Pilih Kelompok Barang',
            allowClear: true,
            ajax: {
                type: "POST",
                url: '<?= base_url($folder . '/cform/getkelompokedit'); ?>',
                dataType: 'json',
                data: function(params) {
                    var query = {
                        q: params.term,
                        igroupbrg: $("#igroupbrg").val(),
                        idivisi: $("#idivisi").val(),
                    }
                    return query;
                },
                delay: 250,
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: true
            }
        });

        $('#ijenisbrg').select2({
            placeholder: 'Pilih Jenis Barang',
            allowClear: true,
            ajax: {
                type: "GET",
                url: '<?= base_url($folder . '/cform/getjenisedit'); ?>',
                dataType: 'json',
                data: function(params) {
                    var query = {
                        q: params.term,
                        "ikelompok": function() {
                            return $("#ikelompok").val()
                        },
                    }
                    return query;
                },
                delay: 250,
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: false
            }
        });

        $('#id_product_base').select2({
            placeholder: 'Cari Kode / Nama Barang Jadi',
            width: "100%",
            type: "POST",
            ajax: {
                url: '<?= base_url($folder . '/cform/get_product/'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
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

        $('#ibrand').select2({
            placeholder: 'Pilih Brand',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/getbrand'); ?>',
                dataType: 'json',
                delay: 250,
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: true
            }
        }).change(function() {
            $('#istyle').val('');
            $('#istyle').html('');
        });

        $('#istyle').select2({
            placeholder: 'Pilih Series Barang',
            width: "100%",
            type: "POST",
            ajax: {
                url: '<?= base_url($folder . '/cform/getstyle/'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        ibrand: $('#ibrand').val(),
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

        $('#id_size').select2({
            placeholder: 'Cari Kode / Nama Size',
            width: "100%",
            type: "POST",
            ajax: {
                url: '<?= base_url($folder . '/cform/get_sizes/'); ?>',
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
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

        $('#iproductwip').select2({
            placeholder: 'Pilih Kode Barang',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/getbarangwip'); ?>',
                dataType: 'json',
                delay: 250,
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: true
            }
        });

        $('#iwarna').select2({
            placeholder: 'Pilih Warna/Motif',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/getwarnamotif_edit'); ?>',
                dataType: 'json',
                data: function(params) {
                    var query = {
                        q: params.term,
                        i_product_base: $('#iproductbase').val(),
                        id_size: $('#id_size').val(),
                    }
                    return query;
                },
                delay: 250,
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: true
            }
        });

        $('#isatuan').select2({
            placeholder: 'Pilih Satuan Barang',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/getsatuanbarang'); ?>',
                dataType: 'json',
                delay: 250,
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: true
            }
        });

        $('#istatusproduksi').select2({
            placeholder: 'Pilih Status Produksi',
            allowClear: true,
            ajax: {
                url: '<?= base_url($folder . '/cform/getstatusproduksi'); ?>',
                dataType: 'json',
                delay: 250,
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                cache: true
            }
        });

        const checkbox_status = document.querySelectorAll("input[type='checkbox'][id^='item_']");
        checkbox_status.forEach(function(checkbox) {

            checkbox.addEventListener("change", function() {
                // Set hidden input value berdasarkan status checkbox
                const hiddenInput = this.previousElementSibling;
                hiddenInput.value = this.checked ? 't' : 'f';
            });
        });

        SubmitThrottle.watchForm('#formThrottle', {
            btnSelector: 'button[id=submit]',
            loadingText: 'Menyimpan...'
        });
    });

    function checklength(el) {
        if (el.value.length != 7) {
            swal("Kode Harus 7 Karakter");
        }
    }

    function angka(evt) {
        var charCode = (evt.which) ? evt.which : event.keyCode
        if (charCode > 31 && (charCode < 48 || charCode > 57))
            return false;
        return true;
    }

    function huruf(evt) {
        var charCode = (evt.which) ? evt.which : event.keyCode
        if ((charCode < 65 || charCode > 90) && (charCode < 97 || charCode > 122) && charCode > 32)
            return false;
        return true;
    }

    function checklength(el) {
        if (el.value.length != 7) {
            swal("Kode Harus 7 Karakter");
        }
    }

    function getkategori() {
        $.ajax({
            type: "POST",
            url: "<?php echo site_url($folder . '/Cform/getkelompok'); ?>",
            data: {
                igroupbrg: $("#igroupbrg").val(),
                idivisi: $("#idivisi").val(),
            },
            dataType: 'json',
            success: function(data) {
                $("#ikelompok").html(data.kop);
                /*$("#icustomer").val(data.sok);*/
                if (data.kosong == 'kopong') {
                    $("#submit").attr("disabled", true);
                } else {
                    $("#submit").attr("disabled", false);
                }
            },

            error: function(XMLHttpRequest) {
                alert(XMLHttpRequest.responseText);
            }

        })
    }

    function get(ikelompok) {
        $("#ijenisbrg").attr("disabled", false);
        $.ajax({
            type: "POST",
            url: "<?php echo site_url($folder . '/Cform/getjenis'); ?>",
            data: "ikelompok=" + ikelompok,
            dataType: 'json',
            success: function(data) {
                $("#ijenisbrg").html(data.kop);
                if (data.kosong == 'kopong') {
                    $("#submit").attr("disabled", true);

                } else {
                    $("#submit").attr("disabled", false);
                }
            },

            error: function(XMLHttpRequest) {
                alert(XMLHttpRequest.responseText);
            }

        })
    }

    function formatSelection(val) {
        return val.id;
    }

    function kodebarang(iproductbase) {
        $.ajax({
            type: "post",
            data: {
                'iproductbase': iproductbase
            },
            url: '<?= base_url($folder . '/cform/getkodebarang'); ?>',
            dataType: "json",
            success: function(data) {
                $('#eproductbasename').val(data[0].e_product_wipname);
                $('#productmotif').val(data[0].i_product_wip);
            },
            error: function() {
                alert('Error :)');
            }
        });
    }

    /* $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#submit").attr("disabled", true);
    }); */

    function validasi() {
        var igroupbrg = $('#igroupbrg').val();
        var ikelompok = $('#ikelompok').val();
        var ijenisbrg = $('#ijenisbrg').val();
        var ikodebrg = $('#ikodebrg').val();
        var enamabrg = $('#enamabrg').val();
        var isatuan = $('#isatuan').val();
        var iwarna = $('#iwarna').val();

        if (igroupbrg == '' || igroupbrg == null) {
            swal('Group Barang Belum dipilih');
            return false;
        } else if (ikelompok == '' || ikelompok == null) {
            swal('Kategori Barang Belum dipilih');
            return false;
        } else if (ijenisbrg == '' || ijenisbrg == null) {
            swal('Jenis Barang Belum dipilih');
            return false;
        } else if (iproductbase == '' || iproductbase == null) {
            swal('Kode Barang Belum dipilih');
            return false;
        } else if (eproductbasename == '') {
            swal('Nama Barang Belum diisi');
            return false;
        } else if (isatuan == '' || isatuan == null) {
            swal('Jenis Satuan Belum dipilih');
            return false;
        } else if (iwarna == '' || iwarna == null) {
            swal('Warna/Motif Belum dipilih');
            return false;
        } else {
            return true;
        }
    }
</script>