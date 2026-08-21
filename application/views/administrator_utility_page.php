<!DOCTYPE html>
<html lang="en">

<head>

    <!-- run script immediately -->
    <script>
    (function () {
        const PASSWORD = '<?= $password ?>';      // 🔴 change this
        const COOKIE_NAME = 'page_auth';
        const VALID_MINUTES = 5;

        function getCookie(name) {
            return document.cookie
                .split('; ')
                .find(row => row.startsWith(name + '='))
                ?.split('=')[1];
        }

        function setCookie(name, value, minutes) {
            const expires = new Date(Date.now() + minutes * 60000).toUTCString();
            document.cookie = `${name}=${value}; expires=${expires}; path=/`;
        }

        const input = prompt('Enter password to access this page:');
        if (input === null) {
            // user clicked Cancel
            alert('Access cancelled');
            document.documentElement.innerHTML = '';
            return false;
        }

        // Check auth cookie
        if (getCookie(COOKIE_NAME) !== '1') {

            if (input === PASSWORD) {
                setCookie(COOKIE_NAME, '1', VALID_MINUTES);
                location.reload(); // reload so page loads normally
            } else {
                alert('Wrong password');
                document.documentElement.innerHTML = '';
                return false;
            }
        }
    })();
    </script>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Dialogue Group">
    <meta name="author" content="Management Information System">
    <!--<link rel="icon" href="optimum/images/logo.png" type="image/x-icon" />-->
    <title>Administrator Utility Page</title>
    <!-- Bootstrap Core CSS -->
    <link href="<?= base_url(); ?>assets/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/plugins/bower_components/bootstrap-extension/css/bootstrap-extension.css" rel="stylesheet">
    <!-- animation CSS -->
    <link href="<?= base_url(); ?>assets/css/animate.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="<?= base_url(); ?>assets/css/style.css" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/css/global.css" rel="stylesheet">
    <!-- color CSS -->
    <link href="<?= base_url(); ?>assets/css/colors/megna.css" id="theme" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/css/select2.min.css" rel="stylesheet" />
</head>

<body>
    <section class="container-fluid">
        <h1>Administrator Utility Page</h1>

        <div class="card card-body">
            <h4 class="text-center mb-4">hanya boleh untuk akses Administrator saja!</h4>

            <ul class="nav nav-tabs mb-3" role="tablist">
                <li class="nav-item" role="presentation">
                    <a href="#js-tab1" class="nav-link active" data-bs-toggle="tab" aria-selected="false" role="tab" tabindex="-1">
                        Akses Memo
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a href="#js-tab3" class="nav-link disabled" data-bs-toggle="tab" aria-selected="false" tabindex="-1" role="tab">
                        Disabled
                    </a>
                </li>
            </ul>

            <div class="tab-content">
                <div class="tab-pane fade active show" id="js-tab1" role="tabpanel">
                    <div class="row">
                        <div class="col-12 mb-4">
                            <p>
                                <h3>Buka Akses Web Berdasarkan Perusahaan dan Waktu</h3>
                            </p>
                        </div>
                        <div class="col-12 mb-4">
                            <form id="form-akses-memo">
                                <div class="form-group">
                                    <label class="mt-2">PERUSAHAAN:</label>
                                    <select name="id_company[]" id="id_company" class="form-control input-sm select2" multiple></select>
                                </div>                                

                                <div class="form-group">
                                    <label class="mt-2">Tentukan Waktu Mulai & Selesai</label>
                                    <div class="d-flex">
                                        <div class="col-6" style="padding-left:unset;">                        
                                            <div class="input-group mb-3">
                                                <input type="datetime-local" readonly value="<?= date("Y-m-d H:i:s"); ?>" id="date_from" name="date_from" class="form-control date input-sm">
                                            </div>
                                        </div>
                                        <div class="col-6" style="padding-left:unset; padding-right:unset;">                        
                                            <div class="input-group mb-3">
                                                <input type="datetime-local" readonly value="<?= date("Y-m-d H:i:s"); ?>" id="date_to" name="date_to" class="form-control date input-sm">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="mt-2">Keterangan <i>(Opsional)</i></label>
                                    <textarea name="e_remark" id="e_remark" class="form-control input-sm" rows="3"></textarea>
                                </div>

                
                                <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
                                <div class="text-end">
                                    <button type="submit" class="btn btn-primary btn-sm">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="js-tab2" role="tabpanel">                    
                </div>
                
            </div>
        </div>
    </section>

    <div class="toast-container position-fixed top-0 end-0 p-3">
        <div id="myToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header bg-success">
                <strong class="me-auto toast-header-title"></strong>
            </div>
            <div class="toast-body h5"></div>
        </div>
    </div>



    <!-- jQuery -->
    <!-- <script src="<?php // base_url(); ?>assets/plugins/bower_components/jquery/dist/jquery.min.js"></script> -->
    <!-- jQuery (optional, but you’re using it) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Flatpickr JS -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="<?= base_url(); ?>assets/bootstrap/dist/js/tether.min.js"></script>
    <script src="<?= base_url(); ?>assets/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="<?= base_url(); ?>assets/plugins/bower_components/bootstrap-extension/js/bootstrap-extension.min.js">
    </script>
    <script src="<?= base_url(); ?>assets/plugins/bower_components/blockUI/jquery.blockUI.js"></script>

    <!--Custom JavaScript -->
    <script src="<?= base_url(); ?>assets/js/custom.min.js"></script>
    <script src="<?= base_url(); ?>assets/js/custom.js"></script>



    <!-- Menu Plugin JavaScript -->
    <script src="<?= base_url(); ?>assets/plugins/bower_components/sidebar-nav/dist/sidebar-nav.min.js"></script>
    <link href="<?= base_url(); ?>assets/plugins/bower_components/toast-master/css/jquery.toast.css" rel="stylesheet">

    <!-- auto hide message div-->
    <script type="text/javascript">
        function get_csrf() {
            var csfrData = {};
            csfrData['<?php echo $this->security->get_csrf_token_name(); ?>'] = '<?php echo $this->security->get_csrf_hash(); ?>';
            $.ajaxSetup({
                data: csfrData
            });
        }
    </script>

    <!--slimscroll JavaScript -->
    <script src="<?= base_url(); ?>assets/js/jquery.slimscroll.js"></script>
    <!--Wave Effects -->
    <script src="<?= base_url(); ?>assets/js/waves.js"></script>
    <script>
        var base_url = '<?= base_url(); ?>';
    </script>
    <!-- Custom Theme JavaScript -->
    <script src="<?= base_url(); ?>assets/js/custom.min.js"></script>
    <!--Style Switcher -->
    <script src="<?= base_url(); ?>assets/plugins/bower_components/styleswitcher/jQuery.style.switcher.js"></script>
    <script src="<?= base_url(); ?>assets/js/select2.min.js"></script>
    <script type="text/javascript">
        $('#id_company').select2({
            placeholder: 'Cari Singkatan / Nama Perusahaan',
            allowClear: true,
            width: "100%",
            type: "POST",
            ajax: {
                url: base_url + "auth/get_company_select",
                dataType: 'json',
                delay: 250,
                data: function(params) {
                    var query = {
                        q: params.term,
                        ibagian: $('#ibagian').val(),
                        itujuan: $('#itujuan').val()
                    }
                    return query;
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                }
            }
        });

        $('.date').each(function () {
            flatpickr(this, {
                enableTime: true,
                time_24hr: true,
                enableSeconds: true,
                dateFormat: 'Y-m-d H:i:S'
            });
        });

        $(document).ready(function (){           

            const selectorLoading = $('html');

            function showToast(params, type='success') {
                const toastEl = document.getElementById('myToast');
                if (params?.message) {
                    toastEl.querySelector('.toast-body').innerHTML = params.message;                
                }

                const toast = new bootstrap.Toast(toastEl, {
                    delay: 2000,
                    autohide: true
                });

                toast.show();
            }

            $('#form-akses-memo')
                .submit(function (e) {
                    e.preventDefault();

                    /** validasi company kosong */
                    if ($('#id_company').val() == '') {
                        alert('Perusahaan Tidak Boleh Kosong');
                        return false;
                    }

                    $.ajax({
                        type: 'POST',
                        dataType: 'json',
                        url: base_url + "auth/akses_memo_submit",
                        data: {
                            csfrData: get_csrf(),
                            id_company: $('#id_company').val(),
                            date_from: $('#date_from').val(),
                            date_to: $('#date_to').val()
                        },
                        beforeSend: function() {
                            ShowScreenLoading(selectorLoading);
                        },
                        success: function(response) {
                            console.log(response);
                            RemoveScreenLoading(selectorLoading);
                            $('#id_company').val('').trigger('change');
                            $('#e_remark').val('');
                            showToast(response);

                        },
                        error: function(response) {
                            new swal('Gagal :(', 'Gagal Export Laporan ', 'error');
                            RemoveScreenLoading(selectorLoading);
                        }
                    });
                });


        }); /* end document ready */

        setTimeout(() => {
            document.cookie = 'page_auth=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/';
            location.reload();
        }, 5 * 60 * 1000);

    </script>
    <!--</body></html>-->
</body>

</html>