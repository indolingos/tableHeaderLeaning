<style>
    .swal2-popup {
        width: 500px;
        /* Set your desired width */
    }

    .swal2-html-container {
        overflow: hidden !important;
    }

    .select2-container.select2-container--default.select2-container--open {
        z-index: 9999 !important;
    }
</style>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-list"></i> <?= $title; ?>
                <?php if (check_role($this->i_menu, 1)) { ?><a href="#" onclick="show('<?= $folder; ?>/cform/tambah/<?= $dfrom; ?>/<?= $dto; ?>/<?= $this->i_menu; ?>/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i
                            class="fa fa-plus"></i> &nbsp;<?= $title; ?></a>
                <?php } ?>

            </div>
            <div class="panel-body table-responsive">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div class="col-md-6">
                    <div class="form-group row">
                        <div class="col-sm-3">
                            <label>Date From</label>
                            <input class="form-control input-sm date" readonly="" type="text" name="dfrom" id="dfrom" value="<?= $dfrom; ?>">
                        </div>
                        <div class="col-sm-3">
                            <label>Date To</label>
                            <input class="form-control input-sm date" readonly="" type="text" name="dto" id="dto" value="<?= $dto; ?>">
                        </div>
                        <div class="col-sm-6">
                            <label>&nbsp;</label><br>
                            <button type="submit" id="submit" class="btn btn-sm btn-info"> <i class="fa fa-search"></i>&nbsp;&nbsp;Cari</button>
                            <button type="button"
                                onclick="view();"
                                class="btn btn-outline btn-sm btn-success">
                                <strong>Tarik Ulang dari Unity<i class="fa fa-refresh fa-lg ml-2"></i></strong>
                            </button>
                        </div>
                    </div>
                </div>
                </form>
                <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nomor Dokumen</th>
                            <th>Tanggal Dokumen</th>
                            <th>Pengirim</th>
                            <th>Nomor Referensi</th>
                            <th>Jenis</th>
                            <th>Keterangan</th>
                            <th>Status Dokumen</th>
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript">
    $(document).ready(function() {
        /*Tidak boleh lebih dari hari ini, dan maksimal mundur 1830 hari (5 tahun) dari hari ini*/
        showCalendar2('.date', null, 0);
        datatablemod('#tabledata', base_url + '<?= $folder; ?>/Cform/data/<?= $dfrom . '/' . $dto; ?>');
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

    function cekcari() {
        if ($('#dfrom').val() != '' && $('#dto').val() == '') {
            swal('Tanggal Sampai Harus Dipilih!!! ');
            return false;
        } else if ($('#dfrom').val() == '' && $('#dto').val() != '') {
            swal('Tanggal Mulai Harus Dipilih!!! ');
            return false;
        } else {
            return true;
        }
    }

    function showLoadingScreen(selector) {
        //include block.js for using this
        $(selector).block({
            // message: '<img src="' + base_url + '/assets/images/loading1.gif" alt="loading" / style="width:5vh !important;"><h1 class="h5 text-white">L o a d i n g</h1>',
            message: 'L o a d i n g',
            centerX: false,
            centerY: false,
            overlayCSS: {
                // backgroundColor: "#fff",
                opacity: 0.8,
                cursor: "wait",
            },
            css: {
                border: 0,
                padding: 0,
                backgroundColor: "none",
            }
        });
    }

    //GLOBAL VARIABLE
    /* var T_I_BAGIAN, T_I_SJ;

    function initLastOption() {
        if (T_I_BAGIAN && T_I_BAGIAN !== '') {
            $("#i_bagian").select2().val(T_I_BAGIAN).trigger("change");
        }

        $('#i_bagian').on('select2:selecting', function(e) {
            const value = e.params.args.data.id;
            T_I_BAGIAN = value;
        })
    } */

    function getTemplateInputSJ() {
        return `<div class="row mb-4">
                    <div class="col-sm-12 text-left">
                        <label class="mt-2 text-danger">Contoh Pengisian : 'SJ-2025-0000001','SJ-2025-0000002'</label>
                    </div>
                    <div class="col-md-12"> 
                        <input class="form-control form-control-sm input-sm" required type="text" name="i_sj" id="i_sj" placeholder="'SJ-2025-0000001','SJ-2025-0000002'" value="" autocomplete="off">                        
                    </div>
                </div>`;
    }

    function getTemplateInputBagian() {
        return `<div class="row mb-4">
            <div class="col-sm-12">
                <div class="form-group">
                    <select class="form-control" id="i_bagian" name="i_bagian">
                        <option value="">PILIH UNIT</option>
                    </select>                
                </div>
            </div>  
        </div>`;
    }

    function getInputTemplate() {
        let html = ``;
        html += getTemplateInputBagian();
        html += getTemplateInputSJ();
        return html;
    }

    function view() {
        Swal.fire({
            title: 'Tarik Ulang SJ',
            html: getInputTemplate(),
            confirmButtonText: 'Submit',
            focusConfirm: false,
            didOpen: () => {
                // Inisialisasi Select2 setelah elemen tersedia di DOM
                $('#i_bagian').select2({
                    placeholder: 'PILIH UNIT',
                    dropdownParent: $('.swal2-container'),
                    width: '100%',
                    allowClear: true,
                    ajax: {
                        url: '<?= base_url($folder . '/cform/get_list_bagian'); ?>',
                        dataType: 'json',
                        delay: 250,
                        data: function(params) {
                            return {
                                q: params.term
                            };
                        },
                        processResults: function(data) {
                            /* console.log(result);

                            const data = mergeLabelSelect2(result?.data || []); */
                            return {
                                results: data
                            };
                        },
                        cache: false
                    }
                });

                const mergeLabelSelect2 = (array) => {
                    let indexes = [];
                    return Object.values(array.reduce((obj, {
                        id,
                        name: text,
                        text: item
                    }) => {
                        if (!indexes.includes(id)) {
                            (obj[text] ??= {
                                text,
                                children: []
                            }).children.push({
                                id,
                                text: item
                            });
                            indexes.push(id);
                        }
                        return obj;
                    }, {}));
                }; // Panggil jika didefinisikan
            },
            preConfirm: () => {
                return {
                    i_bagian: $('#i_bagian').val() ?? null,
                    i_sj: $('#i_sj').val() ?? null,
                };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const {
                    i_bagian,
                    i_sj
                } = result.value;

                // console.log(i_bagian, i_sj);

                if (i_sj == '') {
                    Swal.fire('Gagal :(', 'No. SJ harus Disi', 'error');
                    return;
                }

                const selectorLoading = '#page-wrapper';
                $.ajax({
                    type: 'POST',
                    dataType: 'json',
                    url: '<?= base_url($folder . '/cform/get_surat_jalan'); ?>',
                    data: {
                        'i_bagian': $('#i_bagian').val(),
                        'i_sj': $('#i_sj').val(),
                    },
                    beforeSend: function() {
                        showLoadingScreen(selectorLoading);
                    },
                    success: function(data) {
                        if (data.data === true) {
                            Swal.fire('Success :)', 'Data sudah ditransfer :)', 'error');
                        } else {
                            Swal.fire('Failed :(', 'Data gagal ditransfer :(', 'error');
                        }
                        $(selectorLoading).unblock();
                    },
                    error: function(response) {
                        Swal.fire('Gagal :(', 'Gagal Tarik Data dari Unity', 'error');
                        $(selectorLoading).unblock();
                    },
                    complete: function(data) {
                        $(selectorLoading).unblock();
                    }
                });
            }
        });
    }
</script>