<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading">
                <i class="fa fa-plus"></i> &nbsp; <?= $title; ?> <a href="#"
                onclick="show('<?= $folder; ?>/cform/','#main'); return false;"
                class="btn btn-info btn-sm pull-right"><i class="fa fa-list"></i> <?= $title_list; ?> </a>
            </div>
            <div class="panel-body table-responsive">
                <form>
                    <div id="pesan"></div>
                    <div class="col-md-12">
                        <div class="form-group row">
                            <label class="col-md-12">No Urut</label>
                            <div class="col-sm-12">
                                <input type="hidden" class="form-control text-capitalize" placeholder="Nomor Urut" id="id" name="id" value="<?= $data->id ?>" required>
                                <input type="text" class="form-control text-capitalize" placeholder="Nomor Urut" id="nomor_urut" name="nomor_urut" value="<?= $data->n_customer_sps_term_sort ?>" readonly>
                            </div>                           
                        </div> 
                        
                        <div class="form-group row">
                            <label class="col-md-12">Syarat & Ketentuan</label>
                            <div class="col-sm-12">
                                <textarea class="form-control" id="ckeditor_classic_empty" placeholder="Masukan Syarat Dan Ketentuan..." name="e_customer_sps_term_name"><?= $data->e_customer_sps_term_name ?></textarea>
                            </div>                           
                        </div>

                        <div class="form-group row">
                            <div class="col-sm-6">
                                <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder;?>/cform','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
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

    $(document).ready(function () {
        CKEditorClassic.init();
    });
</script>