<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <!-- <meta http-equiv="X-UA-Compatible" content="IE=edge"> -->
    <meta http-equiv="X-UA-Compatible" content="IE=10; IE=9; IE=8; IE=7; IE=EDGE" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <!--    <link rel="icon" type="image/png" sizes="16x16" href="<?= base_url(); ?>assets/logo.png">-->
    <title>Dialogue Enterprise</title>

    <!-- Bootstrap Core CSS -->
    <link href="<?= base_url(); ?>assets/bootstrap/dist/css/bootstrap.min.css?version=<?= v_js(); ?>" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/plugins/bower_components/bootstrap-extension/css/bootstrap-extension.css?version=<?= v_js(); ?>" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?= base_url(); ?>assets/css/style.css?version=<?= v_js(); ?>" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/css/global.css?v=<?= v_js(); ?>" rel="stylesheet">
    <!-- color CSS -->
    <!-- <link href="<?= base_url(); ?>assets/css/colors/green.css" id="theme" rel="stylesheet"> -->
    <link href="<?= base_url(); ?>assets/css/colors/blue.css" id="theme" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/plugins/bower_components/datatables/jquery.dataTables.min.css" rel="stylesheet" type="text/css" />
    <link href="<?= base_url(); ?>assets/plugins/bower_components/datatables/buttons.dataTables.min.css" rel="stylesheet" type="text/css" />
    <link href="<?= base_url(); ?>assets/css/fixedColumns.dataTables.min.css" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/css/select2.min.css" rel="stylesheet" />
    <link href="<?= base_url(); ?>assets/plugins/bower_components/bootstrap-datepicker/bootstrap-datepicker.min.css" rel="stylesheet" type="text/css" />
    <link href="<?= base_url(); ?>assets/plugins/bower_components/sweetalert/sweetalert.css" rel="stylesheet" type="text/css">
    <link href="<?= base_url(); ?>assets/plugins/bower_components/tablesaw-master/dist/tablesaw.css" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/plugins/bower_components/autocomplete/autocomplete.min.css" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/plugins/bower_components/jquery-wizard-master/css/wizard.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url(); ?>assets/plugins/bower_components/jquery-wizard-master/libs/formvalidation/formValidation.min.css">
    <link rel="stylesheet" href="<?= base_url(); ?>assets/leaflet/leaflet.css">
    <link rel="stylesheet" href="<?= base_url(); ?>assets/css/Control.Geocoder.css">
    <!-- File Upload -->
    <link rel="stylesheet" href="<?= base_url(); ?>assets/plugins/bower_components/dropify/dist/css/dropify.min.css?version=<?= v_js(); ?>">

    <!-- Edittable Datatable -->
    <link rel="stylesheet" href="<?= base_url(); ?>assets/plugins/bower_components/jquery-datatables-editable/datatables.css" />

    <!-- FIXED COLUMN CSS BOOSTRAP -->
    <link href="<?= base_url() . 'assets/css/bootstrap-table.min.css'; ?>" rel="stylesheet">
    <link href="<?= base_url() . 'assets/css/bootstrap-table-fixed-columns.min.css'; ?>" rel="stylesheet">
    <!-- FIXED COLUMN CSS BOOSTRAP -->
    <!--</head>-->
    <!-- <style>
        .dropdown-submenu {
        position: relative;
        }

        .dropdown-submenu a::after {
        transform: rotate(-90deg);
        position: absolute;
        right: 6px;
        top: .8em;
        }

        .dropdown-submenu .dropdown-menu {
        top: 0;
        left: 100%;
        margin-left: .1rem;
        margin-right: .1rem;
        }
    </style> -->

    <!-- tags-input for barcode -->
    <link rel="stylesheet" href="<?= base_url() ?>assets/css/bootstrap-tagsinput.css">
    <link rel="stylesheet" href="<?= base_url() ?>assets/css/custom.css">
    <link rel="stylesheet" href="<?= base_url() ?>assets/js/ViewerImageJS/viewer.min.css">
</head>

<!-- <body oncontextmenu='return false;'> -->

<style>
    /** STYLE FAQ NEW */
    #faq-chat-button {
        position: fixed;
        bottom: 25px;
        right: 25px;
        width: 55px;
        height: 55px;
        background: #03a9f3;
        color: white;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 23px;
        cursor: pointer;
        z-index: 99999;
    }

    /* Badge angka */
    .faq-badge {
        position: absolute;
        top: -5px;
        right: -5px;
        background: red;
        color: white;
        padding: 3px 8px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: bold;
    }
</style>

<body>

    <div id="wrapper">
        <!-- Navigation -->
        <!-- <nav class="navbar navbar-default navbar-static-top m-b-0"> -->
        <nav class="navbar navbar-default m-b-0 navbar-expand-lg navbar-light bg-light" style="padding: 0;">
            <div class="navbar-header"> <a class="navbar-toggle hidden-sm hidden-md hidden-lg " href="javascript:void(0)" data-toggle="collapse" data-target=".navbar-collapse"><i class="icon-grid"></i></a>
                <div class="top-left-part" style="width: 60px;"><a class="logo" href="<?= base_url(); ?>"><b><img src="<?= base_url(); ?>assets/small.png" alt="Codeig" /></b><span class="hidden-xs"></span></a></div>
                <!-- <ul class="nav navbar-top-links navbar-left hidden-xs">
                    <li><a href="javascript:void(0)" class="open-close hidden-xs"><i class="icon-grid"></i></a></li>
                    <li class="nav-item">
                    <a class="nav-link" href="#">Link 1</a>
                    </li>
                    <li class="nav-item">
                    <a class="nav-link" href="#">Link 2</a>
                    </li>

                    
                    <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbardrop" data-toggle="dropdown">
                        Dropdown link
                    </a>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="#">Link 1</a>
                        <a class="dropdown-item" href="#">Link 2</a>
                        <a class="dropdown-item" href="#">Link 3</a>
                    </div>
                    </li>
                </ul> -->
                <ul class="nav navbar-top-links navbar-left hidden-xs">
                    <!-- <li><a href="javascript:void(0)" class="open-close hidden-xs"><i class="icon-grid"></i></a></li> -->
                    <!-- <li class="nav-item navbar-left">
                    <a class="nav-link" href="<?= base_url(); ?>" style="padding: 0 5px;">Dashboard</a>
                    </li> -->
                    <?php if (get_menu()->num_rows() > 0) {
                        foreach (get_menu()->result() as $menuheader) {
                            if ($menuheader->i_parent == '0') { ?>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="#" style="padding: 0 5px;" id="navbarDropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="<?= $menuheader->icon; ?> fa-fw text-white"></i>&nbsp;<?= $menuheader->e_menu; ?>
                                    </a>
                                    <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                                        <?php if (get_submenu($menuheader->i_menu)->num_rows() > 0) {
                                            foreach (get_submenu($menuheader->i_menu)->result() as $submenu) {
                                                if ($submenu->e_folder != "#") { ?>
                                                    <li><a class="dropdown-item" href="#" onclick="removeLocalStorage(); show('<?= $submenu->e_folder; ?>/cform','#main'); return false;"><?= $submenu->e_menu; ?></a></li>
                                                <?php } else { ?>
                                                    <li class="dropdown-submenu">
                                                        <a class="dropdown-item dropdown-toggle" href="#"><?= $submenu->e_menu; ?></a>
                                                        <ul class="dropdown-menu sub-menu">
                                                            <?php if (get_submenu($submenu->i_menu)->num_rows() > 0) {
                                                                foreach (get_submenu($submenu->i_menu)->result() as $subsubmenu) {
                                                                    if ($subsubmenu->e_folder != '#') { ?>
                                                                        <li><a class="dropdown-item" href="#" onclick="removeLocalStorage(); show('<?= $subsubmenu->e_folder; ?>/cform','#main'); return false;" data-placement="bottom" title="<?= $subsubmenu->e_menu; ?>"><?= $subsubmenu->e_menu; ?></a></li>
                                                                    <?php } else { ?>
                                                                        <li class="dropdown-submenu">
                                                                            <a class="dropdown-item dropdown-toggle" href="#"><?= $subsubmenu->e_menu; ?></a>
                                                                            <ul class="dropdown-menu menu-sub">
                                                                                <?php if (get_submenu($subsubmenu->i_menu)->num_rows() > 0) {
                                                                                    foreach (get_submenu($subsubmenu->i_menu)->result() as $sss) { ?>
                                                                                        <li><a class="dropdown-item" href="#" onclick="removeLocalStorage(); show('<?= $sss->e_folder; ?>/cform','#main'); return false;" data-placement="bottom" title="<?= $sss->e_menu; ?>"><?= $sss->e_menu; ?></a></li>
                                                                                <?php }
                                                                                } ?>
                                                                            </ul>
                                                                        </li>
                                                                    <?php }
                                                                    ?>
                                                            <?php }
                                                            } ?>
                                                        </ul>
                                                    </li>
                                        <?php
                                                }
                                            }
                                        } ?>

                                    </ul>
                                </li>
                    <?php }
                        }
                    } ?>

                </ul>
                <ul class="nav navbar-top-links navbar-right hidden-xs" style="margin-right: 2rem!important;">
                    <?php /*
                    <li><a class="nav-link" href="#" onclick="logout()"><i class="icon-logout fa-fw"></i>&nbsp;Log Out</a></li>
                    */ ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbardrop" data-toggle="dropdown">
                            <?= $_SESSION['e_name'] ?>
                        </a>
                        <div class="dropdown-menu">
                            <?php $username = $_SESSION['username']; ?>
                            <a class="dropdown-item" style="padding: 6px 15px;" href="#" onclick="show('mst-user/cform/edit-profile/<?= $username ?>/','#main'); return false;">
                                Profile
                            </a>
                            <a class="dropdown-item" style="padding: 6px 15px;" href="<?= base_url() . 'auth/logout' ?>">
                                Log Out
                            </a>
                        </div>
                    </li>
                </ul>

                <div class="navbar-toggle hidden-sm hidden-md hidden-lg float-right">
                    <?php /*
                    <li><a class="nav-link" href="#" onclick="logout()"><i class="icon-logout fa-fw"></i>&nbsp;Log Out</a></li>
                    */ ?>
                    <div class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-white" href="#" id="navbardrop" data-toggle="dropdown">
                            <?= $_SESSION['e_name'] ?>
                        </a>
                        <div class="dropdown-menu">
                            <?php $username = $_SESSION['username']; ?>
                            <a class="dropdown-item" style="padding: 6px 15px;" href="#" onclick="show('mst-user/cform/edit-profile/<?= $username ?>/','#main'); return false;">
                                Profile
                            </a>
                            <a class="dropdown-item" style="padding: 6px 15px;" href="<?= base_url() . 'auth/logout' ?>">
                                Log Out
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </nav>
        <!-- Left navbar-header -->
        <div class="navbar-default sidebar hidden-sm hidden-md hidden-xl hidden-lg" role="navigation">
            <div class="sidebar-nav navbar-collapse slimscrollsidebar d-none">
                <?php // $menu; 
                ?>
                <?php if (get_menu()->num_rows() > 0) { ?>
                    <ul class="nav in" id="side-menu">

                        <?php foreach (get_menu()->result() as $menuheader) {
                            if ($menuheader->i_parent == '0') { ?>
                                <li class="">
                                    <a class="waves-effect" href="javascript:void(0);">
                                        <i class="<?= $menuheader->icon; ?> fa-fw text-info"></i>
                                        <span class="hide-menu text-info"><?= $menuheader->e_menu; ?>
                                            <span class="fa arrow"></span>
                                        </span>
                                    </a>
                                    <ul class="nav nav-second-level collapse">

                                        <?php if (get_submenu($menuheader->i_menu)->num_rows() > 0) {

                                            foreach (get_submenu($menuheader->i_menu)->result() as $submenu) {
                                                if ($submenu->e_folder != "#") { ?>
                                                    <li class="link-last">
                                                        <a class="waves-effect" href="#" onclick="removeLocalStorage(); show('<?= $submenu->e_folder; ?>/cform','#main'); return false;">
                                                            <span class="hide-menu"><span class="ml-2"><i><?= $submenu->e_menu; ?></i></span></span>
                                                        </a>
                                                    </li>
                                                <?php } else { ?>
                                                    <li class="">
                                                        <a class="waves-effect" href="#">
                                                            <span class="hide-menu text-info"><?= $submenu->e_menu; ?>
                                                                <span class="fa arrow"></span>
                                                            </span>
                                                        </a>
                                                        <ul class="nav nav-second-level collapse">

                                                            <?php if (get_submenu($submenu->i_menu)->num_rows() > 0) {

                                                                foreach (get_submenu($submenu->i_menu)->result() as $subsubmenu) {

                                                                    if ($subsubmenu->e_folder != '#') { ?>
                                                                        <li class="link-last">
                                                                            <a class="waves-effect" href="#" onclick="removeLocalStorage(); show('<?= $subsubmenu->e_folder; ?>/cform','#main'); return false;" data-placement="bottom" title="<?= $subsubmenu->e_menu; ?>">
                                                                                <span class="hide-menu"><span class="ml-2"><i><?= $subsubmenu->e_menu; ?></i></span></span>
                                                                            </a>
                                                                        </li>
                                                                    <?php } else { ?>
                                                                        <li class="">
                                                                            <a class="waves-effect" href="javascript:void(0);">
                                                                                <span class="hide-menu ml-1 text-success">
                                                                                    <?= $subsubmenu->e_menu; ?>
                                                                                    <span class="fa arrow"></span>
                                                                                </span>
                                                                            </a>
                                                                            <ul class="nav nav-third-level collapse">
                                                                                <?php if (get_submenu($subsubmenu->i_menu)->num_rows() > 0) {
                                                                                    foreach (get_submenu($subsubmenu->i_menu)->result() as $sss) { ?>
                                                                                        <li class="link-last">
                                                                                            <a class="waves-effect" href="javascript:void(0)" onclick="removeLocalStorage(); show('<?= $sss->e_folder; ?>/cform','#main'); return false;" data-placement="bottom" title="<?= $sss->e_menu; ?>">
                                                                                                <span class="hide-menu"><span class="ml-2"><i><?= $sss->e_menu; ?></i></span></span>
                                                                                            </a>
                                                                                        </li>
                                                                                <?php }
                                                                                } ?>
                                                                            </ul>
                                                                        </li>
                                                                    <?php }
                                                                    ?>

                                                            <?php }
                                                            } ?>

                                                        </ul>
                                                    </li>
                                        <?php
                                                }
                                            }
                                        } ?>

                                    </ul>
                                </li>
                    <?php }
                        }
                    } ?>

                    </ul>
            </div>
        </div>
        <!-- Left navbar-header end -->


        <!-- Page Content -->
        <div id="page-wrapper">
            <div class="container-fluid">

                <div class="row bg-title blog-shadow-dreamy">
                    <div class="col-lg-3 col-md-4 col-sm-4 col-xs-12">
                        <h4 class="page-title font-weight-bold"><?= $nama_company; ?></h4>
                    </div>
                    <!-- /.col-lg-12 -->
                    <div class="col-lg-9 col-sm-8 col-md-8 col-xs-12">
                        <ol class="breadcrumb">
                            <li> <label>Perusahaan &nbsp;&nbsp;&nbsp;<select class="custom-select select2 form-control-sm" id="perusahaan" onchange="change_perusahaan(this);">
                                        <?php
                                        $id_company     = $this->session->userdata('id_company');
                                        if ($company) {
                                            foreach ($company as $key) { ?>
                                                <option value="<?= $key->id; ?>" <?= ($key->id == $id_company) ? 'selected' : ''; ?>><?= $key->name ?></option>
                                        <?php }
                                        } ?>
                                    </select></li>
                            <li> <label>Departement &nbsp;&nbsp;&nbsp;<select class="custom-select select2 form-control-sm" id="departement" onchange="change_departement(this);">
                                        <option style="display: none;">Pilih</option>
                                        <?php
                                        $i_departement = $this->session->userdata('i_departement');
                                        foreach ($departement as $row) {
                                            if ($departement_user) {
                                                foreach ($departement_user->result() as $riw) {
                                                    if ($row->e_departement_name == $riw->e_departement_name) { ?>
                                                        <option <?php if ($i_departement == $row->i_departement) {
                                                                    echo "selected";
                                                                } ?> value='<?= $row->i_departement; ?>'><?= $row->e_departement_name ?></option>
                                            <?php }
                                                }
                                            }
                                            ?>

                                        <?php } ?>
                                    </select></li>
                            <li> <label>Level &nbsp;&nbsp;&nbsp;<select class="custom-select select2 form-control-sm" id="level" onchange="change_level(this);">
                                        <option style="display: none;">Pilih</option>
                                        <?php
                                        $i_level = $this->session->userdata('i_level');
                                        foreach ($level as $row) {
                                            if ($level_user) {
                                                foreach ($level_user->result() as $riw) {
                                                    if ($row->e_level_name == $riw->e_level_name) { ?>
                                                        <option <?php if ($i_level == $row->i_level) {
                                                                    echo "selected";
                                                                } ?> value='<?= $row->i_level; ?>'><?= $row->e_level_name ?></option>
                                        <?php }
                                                }
                                            }
                                        } ?>
                                    </select></li>
                        </ol>
                    </div>
                </div>
                <div id="loading">
                    <div class="cssload-speeding-wheel"></div>
                </div>
                <div id="main">
                    <!-- <div class="row"> -->

                    <!-- <div class="col-md-3 col-sm-6">
                                        <div class="white-box">
                                            <div class="r-icon-stats">
                                                <i class="fa fa-list-alt"></i>
                                                <div class="bodystate">
                                                    <h1 class="text-center text-danger font-weight-bold font-size-lg"></h1>
                                                    <span class="text-info"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div> -->
                    <div class="row">

                        <?php if ($notif) {
                            foreach ($notif->result() as $idx => $row) { ?>
                                <!-- <div class="col-xl-3 mb-4" onclick="removeLocalStorage(); show('<?= $row->e_folder; ?>/cform/index/<?= $row->dfrom; ?>/<?= $row->dto; ?>','#main'); return false;">
                                    <div class="custom-card">
                                        <div class="custom-card-header">
                                            <h4><?= $row->e_menu; ?></h4>
                                            <div class="custom-badge"><?= $row->total; ?></div>
                                        </div>
                                        <div class="custom-card-body">
                                            <div class="custom-icon-text">
                                                <i class="fa fa-check-circle fa-2x text-danger"></i>
                                                <p><?= $row->total; ?> transaksi menunggu persetujuan</p>
                                            </div>
                                        </div>
                                    </div>
                                </div> -->

                                <!-- <div class="col-xl-4 mb-4">
                                    <div class="container">
                                        <?php $i_level = $this->session->userdata('i_level'); ?>
                                        <div class="doc-card position-relative" onclick="removeLocalStorage(); show('<?= $row->e_folder; ?>/cform/index/<?= $row->dfrom; ?>/<?= $row->dto; ?>','#main'); return false;">
                                            <div class="d-flex justify-content-between">
                                                <div class="doc-title"><?= $row->e_menu; ?></div>
                                                <div class="doc-circle"><?= $row->total ?></div>
                                            </div>
                                            <div class="row justify-content-center">
                                                <?php foreach (json_decode($row->notif) as $key) { ?>
                                                    <div class="col-md-4 text-center">
                                                        <div class="doc-status-title <?= (lower($i_level) == lower($key->i_level)) ? 'text-col-current' : '' ?>">Pending<br><?= $key->e_level_name ?></div>
                                                        <div class="doc-count"><span class="doc-loader"></span><?= $key->n_pending ?> Dokumen</div>
                                                    </div>
                                                <?php }
                                                /* for($i = 1; $i <= (3 - count(json_decode($row->notif))); $i++) { */ ?>
                                                        <div class="col text-center">
                                                        </div>
                                                <?php /* } */ ?>
                                            </div>
                                        </div>
                                    </div>
                                </div> -->
                                <div class="col-xl-3 mb-4">
                                    <div class="notification-card" onclick="removeLocalStorage(); show('<?= $row->e_folder; ?>/cform/index/<?= $row->dfrom; ?>/<?= $row->dto; ?>','#main'); return false;">
                                        <span class="badge <?= $row->total > 0 ? 'badge-danger' : 'badge-success' ?>"><?= $row->total ?></span>
                                        <h3><?= $row->e_menu; ?></h3>

                                        <!-- Progress bar -->
                                        <div class="progress-container jc-space-around">
                                            <?php foreach (json_decode($row->notif) as $key => $val) { ?>
                                                <!-- <div class="step done">1</div> -->
                                                <div class="step <?= $val->class_name ?>"><?= $key + 1 ?></div>
                                                <!-- <div class="step pending">3</div> -->
                                            <?php } ?>
                                        </div>

                                        <!-- Level detail -->
                                        <div class="levels">
                                            <?php foreach (json_decode($row->notif) as $key => $val) { ?>
                                                <!-- <div class="level done">
                                                    <div class="status">Approved<br>Supervisor</div>
                                                    <div class="documents">
                                                    <div class="circle"></div>
                                                    <div class="text">3 Dokumen</div>
                                                    </div>
                                                </div> -->
                                                <div class="level <?= $val->class_name ?>">
                                                    <div class="status"><!-- <?= $val->label_name ?><br> --><?= $val->e_level_name ?></div>
                                                    <div class="documents">
                                                        <span class="icon_lottie d-none"><?= $val->icon_lottie ?></span>
                                                        <div class="circle-loader-container">
                                                            <div class="circle-loader"></div>
                                                            <div class="text"><?= $val->n_pending ?> Dok</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- <div class="level pending">
                                                    <div class="status">Pending<br>General Manager</div>
                                                    <div class="documents">
                                                    <div class="circle"></div>
                                                    <div class="text">0 Dokumen</div>
                                                    </div>
                                                </div> -->
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>

                            <?php } ?>


                        <?php } ?>
                    </div>

                    <div class="row erp-dashboard-notif">

                        <?php if ($notif_referensi) {
                            foreach ($notif_referensi->result() as $key) { ?>
                                <!-- CARD 12 / 3 -->
                                <div class="col-xl-3">
                                    <div class="erp-notif-card shadow erp-notif-waiting" onclick="removeLocalStorage(); show('<?= $key->e_folder; ?>/cform/index/','#main'); return false;">
                                        <div class="erp-notif-icon">
                                            <i class="fa fa-clock-o"></i>
                                        </div>
                                        <div class="erp-notif-content">
                                            <h4>
                                                <?= $key->e_menu; ?>
                                                <span class="erp-badge font-size-lg"><?= $key->total; ?></span>
                                            </h4>
                                            <p>
                                                <?= $key->detail_referensi_menu; ?> telah <b>disetujui</b>.
                                                Menunggu proses <b><?= $key->e_menu; ?></b>.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                        <?php }
                        } ?>
                    </div>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="panel">
                                <div class="panel-heading"></div>
                                <div class="panel-body">
                                    <address class="text-center">
                                        <img src="<?= base_url(); ?>assets/images/logo/<?= check_constant('Logo'); ?>" alt="company-logo" height="200" width="280">
                                    </address>
                                    <table class="table-bordered" cellspacing="1" cellpadding="1" width="100%">
                                        <thead>
                                            <tr>
                                                <th style="padding: 1rem;" width="30%;" class="text-center">Visi</th>
                                                <th style="padding: 1rem;" width="30%;" class="text-center">Misi</th>
                                                <th style="padding: 1rem;" width="30%;" class="text-center">Budaya Hebat</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td style="padding: 1rem;"><?= wordwrap("Visi dari Dialogue Group adalah menjadi partner terpercaya yang mendampingi perjalanan dan peran seorang ibu", 25); ?></td>
                                                <td style="padding: 1rem;">Misi dari Dialogue Group adalah Membangun Kualitas Generasi & Bangsa untuk Kehidupan yang Lebih Baik</td>
                                                <td style="padding: 1rem;">
                                                    HEBAT :<br>
                                                    H : Hidup dalam Kebenaran<br>
                                                    E : Energi Positif Dalam Bekerja dan Melayani<br>
                                                    B : Bekerja Sama Tanpa Membeda-bedakan<br>
                                                    A : Asas Saling Percaya dan Menghormati<br>
                                                    T : Tanggung Jawab Sosial dan Keadilan
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="row">
                        <div class="col-lg-12">
                            <div class="panel panel-info">
                                <div class="panel-heading"> <i class="fa fa-list mr-2"></i> <?= "Stok WIP"; ?></div>
                                <div class="panel-body table-responsive">
                                    <table id="tabledatawip" class="display nowrap" cellspacing="0" width="100%">
                                        <thead>
                                            <tr>
                                                <th width="3%;">No</th>
                                                <th>Kode Barang</th>
                                                <th>Nama Barang</th>
                                                <th>Warna</th>
                                                <th>Stok Jadi</th>
                                                <th>Stok WIP</th>
                                                <th>Stok Jahit</th>
                                                <th>Stok Pengadaan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div> -->
                    <!-- <div class="row">
                        <div class="col-lg-12">
                            <div class="panel panel-info">
                                <div class="panel-heading"> <i class="fa fa-list mr-2"></i> <?= "Stok Material"; ?></div>
                                <div class="panel-body table-responsive">
                                    <table id="tabledatamaterial" class="display nowrap" cellspacing="0" width="100%">
                                        <thead>
                                            <tr>
                                                <th width="3%;">No</th>
                                                <th>Kode Barang</th>
                                                <th>Nama Barang</th>
                                                <th>Satuan</th>
                                                <th>Stok Gudang</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div> -->
                </div>
                <!--/row -->
                <!-- /.row -->

            </div>
            <!-- /.container-fluid -->
            <footer class="footer text-center blog-shadow-dreamy" style="left: 0px;"><i class="fa fa-globe"></i> Generasi Hebat&nbsp; <i class="fa fa-globe"></i> </footer>

            <!-- FAQ NEW -->
            <input type="hidden" id="current_menu" value="" readonly>
            <div id="faq-chat-button">
                <i class="fa fa-question"></i>
                <span id="faq-badge" class="faq-badge">0</span>
            </div>
            <!-- FAQ NEW -->

        </div>
        <!-- /#page-wrapper -->
    </div>
    <!-- /#wrapper -->

    <!-- jQuery -->
    <script src="<?= base_url(); ?>assets/plugins/bower_components/jquery/dist/jquery.min.js?version=<?= v_js(); ?>"></script>
    <script src="<?= base_url(); ?>assets/js/jquery-ui/js/jquery-ui-1.10.3.minimal.min.js?version=<?= v_js(); ?>"></script>
    <!--Wave Effects -->
    <script src="<?= base_url(); ?>assets/js/waves.js?version=<?= v_js(); ?>"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="<?= base_url(); ?>assets/bootstrap/dist/js/tether.min.js?version=<?= v_js(); ?>"></script>
    <script src="<?= base_url(); ?>assets/bootstrap/dist/js/bootstrap.min.js?version=<?= v_js(); ?>"></script>
    <!-- Menu Plugin JavaScript -->
    <script src="<?= base_url(); ?>assets/plugins/bower_components/sidebar-nav/dist/sidebar-nav.min.js?version=<?= v_js(); ?>"></script>
    <!--slimscroll JavaScript -->
    <script src="<?= base_url(); ?>assets/js/jquery.slimscroll.js?version=<?= v_js(); ?>"></script>

    <!-- Edittable Datatable -->
    <script src="<?= base_url(); ?>assets/plugins/bower_components/jquery-datatables-editable/jquery.dataTables.js?version=<?= v_js(); ?>"></script>
    <script src="<?= base_url(); ?>assets/plugins/bower_components/tiny-editable/mindmup-editabletable.js?version=<?= v_js(); ?>"></script>
    <!-- End Edittable Datatable -->

    <script src="<?= base_url(); ?>assets/plugins/bower_components/datatables/jquery.dataTables.min.js?version=<?= v_js(); ?>"></script>
    <!-- start - This is for export functionality only -->
    <script src="<?= base_url(); ?>assets/plugins/bower_components/datatables/dataTables.buttons.min.js"></script>
    <script src="<?= base_url(); ?>assets/plugins/bower_components/datatables/dataTables.rowGroup.min.js"></script>
    <script src="<?= base_url(); ?>assets/plugins/bower_components/datatables/buttons.flash.min.js"></script>
    <script src="<?= base_url(); ?>assets/plugins/bower_components/datatables/jszip.min.js"></script>
    <script src="<?= base_url(); ?>assets/plugins/bower_components/datatables/pdfmake.min.js"></script>
    <script src="<?= base_url(); ?>assets/plugins/bower_components/datatables/vfs_fonts.js"></script>
    <script src="<?= base_url(); ?>assets/plugins/bower_components/datatables/buttons.html5.min.js"></script>
    <script src="<?= base_url(); ?>assets/plugins/bower_components/datatables/buttons.print.min.js"></script>
    <script src="<?= base_url(); ?>assets/js/dataTables.fixedColumns.min.js"></script>
    <script src="<?= base_url(); ?>assets/js/select2.min.js"></script>
    <script src="<?= base_url(); ?>assets/plugins/bower_components/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
    <script src="<?= base_url(); ?>assets/js/cbpFWTabs.js"></script>
    <script src="<?= base_url(); ?>assets/plugins/bower_components/sweetalert/sweetalert.min.js"></script>
    <script src="<?= base_url(); ?>assets/plugins/bower_components/autocomplete/autocomplete.min.js"></script>
    <script src="<?= base_url(); ?>assets/plugins/bower_components/bootbox/bootbox.min.js"></script>
    <script src="<?= base_url(); ?>assets/plugins/bower_components/tablesaw-master/dist/tablesaw.js"></script>
    <script src="<?= base_url(); ?>assets/plugins/bower_components/blockUI/jquery.blockUI.js"></script>
    <script src="<?= base_url(); ?>assets/plugins/bower_components/jquery-wizard-master/dist/jquery-wizard.min.js"></script>
    <!-- FormValidation plugin and the class supports validating Bootstrap form -->
    <script src="<?= base_url(); ?>assets/plugins/bower_components/jquery-wizard-master/libs/formvalidation/formValidation.min.js"></script>
    <script src="<?= base_url(); ?>assets/plugins/bower_components/jquery-wizard-master/libs/formvalidation/bootstrap.min.js"></script>
    <script src="<?= base_url(); ?>assets/leaflet/leaflet.js"></script>
    <script src="<?= base_url(); ?>assets/js/Control.Geocoder.js"></script>
    <!-- File Upload -->
    <script src="<?= base_url(); ?>assets/plugins/bower_components/dropify/dist/js/dropify.min.js?version=<?= v_js(); ?>"></script>

    <!--numberformat JavaScript -->
    <script src="<?= base_url(); ?>assets/js/jquery.number.min.js?version=<?= v_js(); ?>"></script>
    <script src="<?= base_url(); ?>assets/js/jquery.floatThead.min.js?version=<?= v_js(); ?>"></script>
    <script src="<?= base_url(); ?>assets/js/freeze-table.js?version=<?= v_js(); ?>"></script>
    <script src="<?= base_url(); ?>assets/bootstrap/js/tooltip.js?version=<?= v_js(); ?>"></script>

    <!-- TABLE BOOSTRAP FIXED COLUMN -->
    <script src="<?= base_url() . 'assets/js/bootstrap-table.min.js'; ?>"></script>
    <script src="<?= base_url() . 'assets/js/bootstrap-table-fixed-columns.min.js'; ?>"></script>
    <script src="<?= base_url() . 'assets/js/tableExport.min.js'; ?>"></script>
    <script src="<?= base_url() . 'assets/js/bootstrap-table-export.min.js'; ?>"></script>
    <!-- END TABLE BOOSTRAP FIXED COLUMN -->

    <!-- JS BARCODE -->
    <script src="<?= base_url() . 'assets/js/jsbarcode.all.min.js'; ?>"></script>
    <!-- END OF JS BARCODE -->

    <!-- JS VIEWER IMAGE -->
    <script src="<?= base_url() . 'assets/js/ViewerImageJS/viewerjs.min.js'; ?>"></script>
    <!-- END OF JS VIEWER IMAGE -->

    <!-- JQUERY LONGCLICK -->
    <script src="<?= base_url(); ?>assets/plugins/bower_components/longclick/jquery.longclick-min.js?version=<?= v_js(); ?>"></script>
    <!-- END JQUERY LONGCLICK -->

    <!-- drawing signature -->
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.2.0/dist/signature_pad.umd.min.js"></script>
    <!-- drawing signature -->

    <?php /* <input type="hidden" id="closing" value="<?php echo $cls ?>"> */ ?>
    <?php /** get periode aktif */
    $_closing = get_periode_aktif();
    // Extract the year and month from the period
    $year = substr(trim($_closing), 0, 4);
    $month = substr(trim($_closing), 4, 2);
    // Create the date string in the desired format
    $periode_aktif = "$year-$month" . "-01";
    ?>
    <input type="hidden" id="closing" value="<?= $periode_aktif ?>">
    <!-- End -->
    <script src="<?= base_url() . 'assets/js/lottie/lottie.min.js' ?>"></script>
    <script>
        var containers = document.querySelectorAll('.circle-loader');
        containers.forEach(container => {
            let iconLottie = container.closest('.documents').querySelector('.icon_lottie').innerText;
            let animationData = `<?= base_url('assets/lottieanimation/') ?>${iconLottie}`;
            lottie.loadAnimation({
                container: container,
                path: animationData,
                renderer: 'svg',
                loop: true,
                autoplay: true,
            });
        });
    </script>

    <script>
        // $(document).ajaxSuccess(function(event, xhr, settings) {
        //     try {
        //         const response = JSON.parse(xhr.responseText);

        //         if (response.status === false && response.redirect) {
        //             window.location.href = response.redirect;
        //         }
        //     } catch (e) {
        //         // Bukan JSON, tidak masalah, biarkan
        //     }
        // });

        $(document).ajaxSuccess(function(event, xhr, settings) {
            try {
                const res = JSON.parse(xhr.responseText);
                if (res.status === false && res.redirect) {
                    window.location.href = res.redirect;
                }
            } catch (e) {}
        });

        $.ajaxPrefilter(function(options, originalOptions, jqXHR) {
            const originalSuccess = options.success;
            options.success = function(data, textStatus, jqXHR) {
                if (data && data.status === false && data.redirect) {
                    window.location.href = data.redirect;
                    return;
                }
                if (typeof originalSuccess === 'function') {
                    originalSuccess(data, textStatus, jqXHR);
                }
            };
        })


        // console.log('<?= get_periode_aktif() ?>');
        // navbar fixed top //

        // navbar fixed top end //

        var base_url = '<?= base_url(); ?>';
        var rak = 'rak';
        var tingkat_rak = 'tingkat_rak';
        var today = new Date("<?= $today; ?>");
        var holiday = [<?= "'" . implode("','", $holiday) . "'"; ?>];
        var periode_aktif = '<?= get_periode_aktif(); ?>';
        console.log(holiday);
        $(document).ready(function() {
            tooltip();
            let right = [4, 5, 6, 7];
            let kanan = [4];
            /* datatablemain('#tabledatawip', base_url + 'main/data_wip', right);
            datatablemain('#tabledatamaterial', base_url + 'main/data_material', kanan); */

            /** FAQ NEW */
            $(document).on("click", "#faq-chat-button", function() {
                let i_menu = $("#current_menu").val();
                let totalFaQ = parseInt($("#faq-badge").text().trim());

                if (i_menu && totalFaQ > 0) {
                    let url = base_url + "main/viewFaQ?i_menu=" + i_menu;
                    window.open(url, "_blank");
                } else {
                    swal("Maaf :(", "FAQ Tidak Ditemukan.", "warning");
                }
            });

        });
        document.onkeydown = function(e) {
            // if (event.keyCode == 123) {
            //     return false;
            // }
            if (e.ctrlKey && e.shiftKey && (e.keyCode == 'I'.charCodeAt(0) || e.keyCode == 'i'.charCodeAt(0))) {
                return false;
            }
            if (e.ctrlKey && e.shiftKey && (e.keyCode == 'C'.charCodeAt(0) || e.keyCode == 'c'.charCodeAt(0))) {
                return false;
            }
            if (e.ctrlKey && e.shiftKey && (e.keyCode == 'J'.charCodeAt(0) || e.keyCode == 'j'.charCodeAt(0))) {
                return false;
            }
            if (e.ctrlKey && (e.keyCode == 'U'.charCodeAt(0) || e.keyCode == 'u'.charCodeAt(0))) {
                return false;
            }
            if (e.ctrlKey && (e.keyCode == 'S'.charCodeAt(0) || e.keyCode == 's'.charCodeAt(0))) {
                return false;
            }
        }

        function logout() {
            let departement = $(`#departement`).val();
            let level = $(`#level`).val();
            location.href = `${base_url}auth/logout/${departement}/${level}`;
        }

        $('.select2').select2({
            width: '100%'
        });
    </script>
    <script src="<?= base_url(); ?>assets/js/sweetalert.js?version=<?= v_js(); ?>"></script>
    <script src="<?= base_url(); ?>assets/js/custom.min.js?v=<?= v_js(); ?>"></script>
    <script src="<?= base_url() ?>assets/js/bootstrap-tagsinput.js"></script>
    <script src="<?= base_url(); ?>assets/js/StockMaterial.js?v=<?= v_js(); ?>"></script>
    <!--</body>
        </html>-->
</body>

</html>