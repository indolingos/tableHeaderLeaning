<style>
    .menu-group {
        margin-bottom: 20px;
    }
    .menu-group-title {
        font-weight: bold;
        margin-bottom: 8px;
        font-size: 15px;
    }
    .menu-grid {
        column-count: 4;
        column-gap: 20px;
    }
    .menu-item-wrap {
        display: inline-block;
        width: 100%;
        margin-bottom: 10px;
    }
    .big-check {
        width: 20px;
        height: 20px;
        cursor: pointer;
        accent-color: #007bff;
    }
    .big-check:hover {
        filter: brightness(1.1);
    }
    .bootstrap-tagsinput {
        width: 100% !important;
        min-height: 38px;
        line-height: 32px;
        padding: 6px 8px;
        border-radius: 4px;
    }
    .bootstrap-tagsinput .tag {
        background: #007bff;
        color: #fff;
        padding: 4px 8px;
        border-radius: 4px;
    }
</style>
<head>
    <link href="<?= base_url(); ?>assets/js/tags/bootstrap-tagsinput.css" rel="stylesheet" type="text/css">
</head>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#"
                onclick="show('<?= $folder; ?>/cform/','#main'); return false;"
                class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <form id="myForm" enctype="multipart/form-data">

                <input type="hidden" name="id" id="id" class="form-control" value="<?= $data->id ?>" readonly required>

                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="col-md-12">
                                            <label for="e_question">Pertanyaan</label>
                                            <textarea type="text" name="e_question" id="e_question" value="" class="form-control input-sm" placeholder="Pertanyaan" required><?= $data->e_question ?></textarea>
                                        </div>
                                        
                                        <div class="col-md-12 mt-4">
                                            <label for="e_answer">Jawaban</label>
                                            <textarea type="text" name="e_answer" id="ckeditor_classic_empty" class="form-control input-sm" value="" placeholder="Jawaban" required><?= $data->e_answer ?></textarea>
                                        </div>

                                        <div class="col-md-12 mt-4 mb-4">
                                            <label for="e_keyword">Kata Kunci</label>
                                            <input type="text" name="e_keyword" id="e_keyword" class="form-control" value="<?= $data->keyword ?>" placeholder="Kata Kunci" width="100%" data-role="tagsinput" required>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <span>&nbsp;</span>
                                        <table id="tableFile" class="table color-table inverse-table table-bordered class" cellpadding="8" cellspacing="1" width="100%">
                                            <thead>
                                                <tr>
                                                    <th width="5%">No</th>
                                                    <th width="40%">Upload File</th>
                                                    <th width="50%">Keterangan</th>
                                                    <th width="5%">
                                                        <button type="button" class="btn btn-circle btn-inverse"><i class="fa fa-plus-circle" id="addFileRow"></i></button>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $count = 0;
                                                foreach($file->result() as $row) { $count++ ?>
                                                    <tr>
                                                        <td class="text-center">
                                                            <spanx id="snum<?= $count; ?>"><?= $count; ?></spanx>
                                                            <input type="hidden"  data-row="<?= $count; ?>" name="id_file[]" id="id_file<?= $count ?>" value="<?= $row->id ?>" readonly>
                                                            <input type="hidden"  data-row="<?= $count; ?>" name="update_file[]" id="update_file<?= $count ?>" value="f" readonly>
                                                        </td>
                                                        <td style="text-align: center;">
                                                            <div class="upload-container">
                                                                <i class="fa fa-upload text-primary upload-icon" style="cursor: pointer;" title="Upload File SP"></i>
                                                                <input type="hidden" data-row="<?= $count; ?>" name="e_path_file_old[]" id="e_path_file_old<?= $count; ?>" value="<?= $row->e_path_file ?>" readonly>
                                                                <input type="file" class="d-none" data-row="<?= $count; ?>" name="faq_file[]" id="faq_file<?= $count; ?>" accept=".pdf,.doc,.docx">
                                                                <div id="file_name<?= $count; ?>" class="file-name"></div>
                                                            </div>
                                                            <?php if (!empty($row->e_path_file)) { ?>
                                                                <a href="<?= $row->e_path_read_server . $row->e_path_file ?>" target="_blank">
                                                                    <span id="url_file<?= $count; ?>"><i class="ti-file"></i> Preview</span>
                                                                </a>
                                                            <?php } ?>
                                                        </td>
                                                        <td>
                                                            <textarea type="text" class="form-control input-sm" data-row="<?= $count; ?>" name="e_path_info[]" id="e_path_info<?= $count; ?>" placeholder="Keterangan"><?= $row->e_path_info ?></textarea>
                                                        </td>
                                                        <td class="text-center"><button type="button" class="ibtnDel btn btn-sm btn-circle btn-danger"><i class="ti-close"></i></button></td>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                            <input type="hidden" name="jml" id="jml" value="<?= $count; ?>">
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="row">
                            <div class="col-sm-6">
                                <button type="button" id="submit" class="btn btn-success btn-rounded btn-sm"> <i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>&nbsp;
                                <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder;?>/cform','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                            </div>
                        </div>
                    </div>
                    
                    <hr style="margin-top: 2px; background-color: black;">

                    <div class="form-group col-md-12 mb-3 d-flex align-items-center">
                        <input type="checkbox" id="chk_all_global" class="big-check">
                        <label for="chk_all_global mt-4" style="cursor:pointer; font-weight:bold; margin-left: 8px;">
                            Pilih Semua Menu
                        </label>
                    </div>


                    
                    <div class="form-group col-md-12 mt-3">
                        <div class="row">
                            <div class="menu-grid">
    
                                <?php
                                // ===== PREPARE DATA =====
    
                                // Group parent → children
                                $children = [];
                                foreach ($menu as $row) {
                                    $children[$row->i_parent][] = $row;
                                }
    
                                // Map id → menu name
                                $parentNameMap = [];
                                foreach ($menu as $m) {
                                    $parentNameMap[$m->i_menu] = $m->e_menu;
                                }
                                ?>
    
                                <?php foreach ($parentNameMap as $pid => $pname) { ?>
    
                                    <?php
                                        // Ambil child level 1
                                        $level1 = $children[$pid] ?? [];
    
                                        // Ambil child FAQ yang tidak punya submenu
                                        $validChild = [];
                                        foreach ($level1 as $c) {
                                            $childId = $c->i_menu;
                                            $hasSub  = !empty($children[$childId]);
    
                                            if ($c->f_faq && !$hasSub) {
                                                $validChild[] = $c;
                                            }
                                        }
    
                                        if (empty($validChild)) continue;
    
                                        $tableId = "tbl_" . $pid;
                                        $selectAllId = "chk_all_" . $pid;
                                    ?>
    
                                    <div class="menu-item-wrap">
                                        <div class="menu-group">
    
                                            <div class="menu-group-title">
                                                <?= $pname ?>
                                            </div>
    
                                            <table class="table color-table inverse-table table-bordered table-striped menuTable" id="<?= $tableId ?>" style="background: #fff;">
                                                <thead>
                                                    <tr>
                                                        <th width="5%" class="text-center">
                                                            <input type="checkbox" class="big-check" id="<?= $selectAllId ?>">
                                                        </th>
                                                        <th>Menu</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($validChild as $c) { ?>
                                                        <tr>
                                                            <td class="text-center">
                                                                <input
                                                                    type="checkbox" class="big-check"
                                                                    name="i_menu[]"
                                                                    value="<?= $c->i_menu ?>"
                                                                    id="m<?= $c->i_menu ?>"
                                                                >
                                                            </td>
                                                            <td>
                                                                <label for="m<?= $c->i_menu ?>" style="cursor:pointer;">
                                                                    <?= $c->e_menu ?>
                                                                </label>
                                                            </td>
                                                        </tr>
                                                    <?php } ?>
                                                </tbody>
                                            </table>
    
                                        </div>
                                    </div>
    
                                <?php } ?>
    
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="<?= base_url(); ?>assets/js/tags/bootstrap-tagsinput.min.js"></script>
<script src="<?= base_url(); ?>assets/ckeditor/ckeditor_classic.js"></script>

<script>
    let editorInstance;
    const CKEditorClassic = function() {
        const _componentCKEditorClassic = function() {
            if (typeof ClassicEditor === 'undefined') {
                console.warn('Warning - ckeditor_classic.js is not loaded.');
                return;
            }

            // Destroy old instance if exists
            if (editorInstance) {
                editorInstance.destroy()
                    .then(() => {
                        initEditor();
                    })
                    .catch(error => console.error(error));
            } else {
                initEditor();
            }

            function initEditor() {
                ClassicEditor.create(document.querySelector('#ckeditor_classic_empty'), {
                    heading: {
                        options: [
                            { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
                            { model: 'heading1', view: 'h1', title: 'Heading 1', class: 'ck-heading_heading1' },
                            { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' }
                        ]
                    },
                    toolbar: [
                        'heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote',
                        'undo', 'redo'
                    ],
                })
                .then(editor => {
                    editorInstance = editor;
                })
                .catch(error => console.error(error));
            }
        };

        return {
            init: function() {
                _componentCKEditorClassic();
            }
        };
    }();

    $(document).ready(function() {
        CKEditorClassic.init();

        for (let i = 1; i <= $("#jml").val(); i++) {
            console.log($("#update_file" + i).val());

            $("#faq_file" + i).siblings('.upload-icon').on('click', function () {
                $(this).siblings('input[type="file"]').click();
            });	

            $("#faq_file" + i).on('change', function () {
                let row = $(this).data('row'); 
                var fileName = $(this).val().split('\\').pop(); 
                $("#file_name" + row).text(fileName); 
                $("#url_file" + row).text('');
                $("#update_file" + row).val('t');
            });
        }

        let selectedMenu = <?= $data->i_menu ?>; 
        selectedMenu.forEach(function(item){
            let id = item.i_menu;
            $("#m" + id).prop("checked", true);
        });

        /* === SET SELECT ALL PER TABEL === */
        $(".menuTable").each(function(){
            let table = $(this);
            let selectAll = table.find("thead input[type=checkbox]");
            let child = table.find("tbody input[type=checkbox]");

            // JIKA SEMUA MENU DIDALAM TABLE TERPILIH, SELECT ALL PER TABLE MENU CHECKED
            if (child.length > 0 && child.length === child.filter(":checked").length) {
                selectAll.prop("checked", true);
            }
        });

        /* === SET GLOBAL CHECKBOX === */
        let allChild = $("input[name='i_menu[]']");
        let allChecked = $("input[name='i_menu[]']:checked");

        // JIKA SEMUA MENU TERPILIH CHEKCKBOX GLOBAL ATAU PILIH SEMUA MENU CHECKED
        if (allChild.length > 0 && allChild.length === allChecked.length) {
            $("#chk_all_global").prop("checked", true);
        }

        // TAGS INPUT
        $('#e_keyword').tagsinput({
            trimValue: true,
        });

        // CHECKBOX GLOBAL (ALL TABLE)
        $('#chk_all_global').on('change', function() {
            let checked = $(this).is(':checked');
            $('.menuTable tbody input[type="checkbox"]').prop('checked', checked);
            $('.menuTable thead input[type="checkbox"]').prop('checked', checked);
        });

        $('.menuTable').each(function() {
            let table = $(this);
            let selectAll = table.find('thead input[type="checkbox"]');
            let child = table.find('tbody input[type="checkbox"]');

            selectAll.on('change', function() {
                child.prop('checked', $(this).is(':checked'));
            });

            child.on('change', function() {
                selectAll.prop('checked', child.length === child.filter(':checked').length);
            });
        });

        var i = $("#jml").val();
        $("#addFileRow").on("click", function() {
            i++;
            $("#jml").val(i);

            var no = $("#tableFile tbody tr").length;
            no++;
            
            var newRow = $("<tr>");
            var cols = "";

            cols += `<td class="text-center">
                        <spanx id="snum${i}">${no}</spanx>
                        <input type="hidden" data-row="${i}" name="id_file[]" id="id_file${i}" value="" readonly>
                        <input type="hidden" data-row="${i}" name="update_file[]" id="update_file${i}" value="f" readonly>
                    </td>`;
            cols += `<td style="text-align: center;">
                        <input type="hidden" data-row="${i}" name="e_path_file_old[]" id="e_path_file_old${i}" readonly>
                        <div class="upload-container">
                            <i class="fa fa-upload text-primary upload-icon" style="cursor: pointer;" title="Upload File FAQ"> Upload</i>
                            <input type="file" class="d-none" data-row="${i}" name="faq_file[]" id="faq_file${i}" accept=".pdf,.doc,.docx">
                            <div id="file_name${i}" class="file-name"></div>
                        </div>
                    </td>`;
            cols += `<td>
                        <textarea type="text" class="form-control input-sm" data-row="${i}" name="e_path_info[]" id="e_path_info${i}" placeholder="Keterangan"></textarea>
                    </td>`;
            cols += `<td class="text-center"><button type="button" class="ibtnDel btn btn-sm btn-circle btn-danger"><i class="ti-close"></i></button></td>`;

            newRow.append(cols);
            $("#tableFile").append(newRow);

            $("#faq_file" + i).siblings('.upload-icon').on('click', function () {
                $(this).siblings('input[type="file"]').click();
            });	

            $("#faq_file" + i).on('change', function () {
                let row = $(this).data('row'); 
                var fileName = $(this).val().split('\\').pop(); 
                $("#file_name" + row).text(fileName); 
            });
        });

        $("#tableFile").on("click", ".ibtnDel", function(event) {
            var row = $(this).closest("tr");
            var idFile = row.find('input[id^="id_file"]').val();
            
            // JIKA ROW YANG DIHAPUS MEMILIKI FILE, MAKA HAPUS JUGA FILE NYA
            if (idFile) {
                swal({
                    title: "Hapus File ??",
                    text: "File akan terhapus secara langsung.",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#DD6B55",
                    confirmButtonText: "Ya, Hapus!",
                    cancelButtonText: "Tidak, batalkan!",
                    closeOnConfirm: false,
                    closeOnCancel: true
                }, function (isConfirm) {
                    if (isConfirm) {
                        $.ajax({
                            url: "<?= base_url($folder . '/cform/deleteFile'); ?>",
                            type: "POST",
                            dataType: "json",
                            data: {idFile : idFile},
                            success: function (res) {
                                if (res.status) {
                                    row.remove();
                                    var obj = $("#tableFile tr:visible").find("spanx");
                                    $.each(obj, function(key, value) {
                                        id = value.id;
                                        $("#" + id).html(key + 1);
                                    });

                                    swal("Sukses!", "File berhasil dihapus.", "success");
                                } else {
                                    swal("Gagal :(", "File Gagal Dihapus.", "error");
                                }
                            },
                            error: function () {
                                swal("Gagal :(", "Terjadi Kesalahan Tidak Diketahui.", "error");
                            }
                        });
                    } else {
                        
                    }
                });
            } else {
                row.remove();
                var obj = $("#tableFile tr:visible").find("spanx");
                $.each(obj, function(key, value) {
                    id = value.id;
                    $("#" + id).html(key + 1);
                });
            }


        });

        /** SUBMIT DATA (SIMPAN) */
        $("#submit").click(function(event) {

            /* VALIDASI PERTANYAAN */
            if ($.trim($("#e_question").val()) == "") {
                swal("Oops!", "Pertanyaan harus diisi.", "warning");
                return false;
            }

            /* VALIDASI JAWABAN */
            const editorData = editorInstance.getData().trim();
            if (editorData === "") {
                swal("Maaf :(", "Jawaban Harus Di Isi.", "error");
                return false;
            }
            $('textarea[name="e_answer"]').val(editorData);

            /* VALIDASI TAGS INPUT (KATA KUNCI) */
            let keywords = $("#e_keyword").tagsinput('items');
            if (keywords.length == 0) {
                swal("Oops!", "Masukkan minimal 1 kata kunci.", "warning");
                return false;
            }

            /* VALIDASI MENU CHECKBOX */
            let selectedMenu = $("input[name='i_menu[]']:checked").length;
            if (selectedMenu == 0) {
                swal("Oops!", "Pilih minimal 1 menu.", "warning");
                return false;
            }

            let formData = new FormData(document.getElementById('myForm'));
            
            $.ajax({
                type: "POST",
                url: '<?= base_url($folder . '/cform/update/'); ?>',
                data: formData,
                processData: false,
                contentType: false,
                dataType: "json",
                success: function (data) {
                    if (data.sukses == true) {
                        swal({
                            title: "Sukses!",
                            text: data.message,
                            type: "success",
                            confirmButtonText: "OK"
                        }, function() {
                            show('<?= $folder;?>/cform','#main');
                        });
                    } else {
                        swal("Maaf :(", data.message, "error");
                    }
                },
                error: function () {
                    alert("Terjadi kesalahan saat menyimpan data.");
                }
            });
        });

    });
</script>
