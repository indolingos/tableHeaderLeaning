<style>
    #table-edit td,
    #table-edit th {
        vertical-align: middle;
    }

    td.editable {
        cursor: pointer;
        min-width: 140px;
        position: relative;
    }

    td.editing {
        padding: 0 !important;
        background: #fff3cd;
    }

    td.saved {
        background: #d4edda !important;
    }

    td.error {
        background: #f8d7da !important;
    }

    .cell-input {
        width: 100%;
        border: 0;
        padding: .5rem;
        height: 38px;
    }

    .row-new {
        background: #e2f0ff;
    }

    .action-btn {
        width: 35px;
    }
</style>

<link rel="stylesheet" href="<?= base_url(); ?>assets/plugins/bower_components/jquery-datatables-editable/datatables.css" />
<link href="<?= base_url(); ?>assets/plugins/bower_components/sidebar-nav/dist/sidebar-nav.min.css" rel="stylesheet">
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-list"></i>
                <?= $title; ?>
                <?php if (check_role($this->i_menu, 1)) { ?><a href="#"
                        onclick="show('<?= $folder; ?>/cform/tambah/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"
                        class="btn btn-info btn-sm pull-right"><i class="fa fa-plus"></i> &nbsp;<?= $title; ?></a>
                <?php } ?>
            </div>
            <div class="panel-body table-responsive">
                <div class="row">
                    <div class="col-md-12">
                        <!-- Tabstyle start -->
                        <section>
                            <div class="sttabs tabs-style-bar">
                                <nav>
                                    <ul>
                                        <li><a href="#section-bar-1" class="sticon ti-stats-up"><span>TARGET AREA</span></a></li>
                                        <li><a href="#section-bar-2" class="sticon ti-stats-down"><span>TARGET CUSTOMER</span></a></li>
                                    </ul>
                                </nav>
                                <div class="content-wrap">
                                    <section id="section-bar-1">

                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="panel-body border-1 table-responsive">
                                                    <?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                                                    <div class="col-md-5">
                                                        <div class="form-group row">
                                                            <label class="col-md-4">Bulan From</label>
                                                            <label class="col-md-4">Bulan To</label>
                                                            <label class="col-md-4"></label>
                                                            <div class="col-sm-4">
                                                                <input class="form-control input-sm date" readonly="" type="text" name="dfrom" id="dfrom" value="<?= $dfrom ?>">
                                                            </div>
                                                            <div class="col-sm-4">
                                                                <input class="form-control input-sm date" readonly="" type="text" name="dto" id="dto" value="<?= $dto ?>">
                                                            </div>
                                                            <div class="col-sm-2">
                                                                <button type="submit" id="submit" class="btn btn-info btn-block btn-sm"> <i
                                                                        class="fa fa-search"></i>&nbsp;&nbsp;Cari</button>
                                                            </div>
                                                            <div class="col-sm-2">
                                                                <?php if (check_role($this->i_menu, 1)) { ?>
                                                                    <button type="button" class="btn btn-block btn-primary btn-sm"> <i class="fa fa-plus mr-2" onclick="show('<?= $folder; ?>/cform/tambah/<?= $dfrom . "/" . $dto; ?>','#main'); return false;"></i>Tambah</button>
                                                                <?php } ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    </form>
                                                    <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                                                        <thead>
                                                            <tr>
                                                                <th width="2%;">No</th>
                                                                <th>Periode</th>
                                                                <th>Area</th>
                                                                <th>Target</th>
                                                                <th width="3%;">Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <!-- </div> -->
                                        </div>
                                    </section>
                                    <section id="section-bar-2">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <table class="table table-striped table-bordered" id="editable-datatable">
                                                    <thead>
                                                        <tr>
                                                            <th>Rendering engine</th>
                                                            <th>Browser</th>
                                                            <th>Platform(s)</th>
                                                            <th>Engine version</th>
                                                            <th>CSS grade</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr id="1" class="gradeX">
                                                            <td class="editable">Trident</td>
                                                            <td class="editable">Internet Explorer 4.0 </td>
                                                            <td class="editable">Win 95+</td>
                                                            <td class="center">4</td>
                                                            <td class="center">X</td>
                                                        </tr>
                                                        <tr id="2" class="gradeC">
                                                            <td class="editable">Trident</td>
                                                            <td class="editable">Internet Explorer 5.0</td>
                                                            <td class="editable">Win 95+</td>
                                                            <td class="center">5</td>
                                                            <td class="center">C</td>
                                                        </tr>
                                                        <tr id="3" class="gradeA">
                                                            <td class="editable">Trident</td>
                                                            <td class="editable">Internet Explorer 5.5</td>
                                                            <td class="editable">Win 95+</td>
                                                            <td class="center">5.5</td>
                                                            <td class="center">A</td>
                                                        </tr>
                                                        <tr id="4" class="gradeA">
                                                            <td class="editable">Trident</td>
                                                            <td class="editable">Internet Explorer 6</td>
                                                            <td class="editable">Win 98+</td>
                                                            <td class="center">6</td>
                                                            <td class="center">A</td>
                                                        </tr>
                                                        <tr id="5" class="gradeA">
                                                            <td class="editable">Trident</td>
                                                            <td class="editable">Internet Explorer 7</td>
                                                            <td class="editable">Win XP SP2+</td>
                                                            <td class="center">7</td>
                                                            <td class="center">A</td>
                                                        </tr>
                                                        <tr id="6" class="gradeA">
                                                            <td class="editable">Trident</td>
                                                            <td class="editable">AOL browser (AOL desktop)</td>
                                                            <td class="editable">Win XP</td>
                                                            <td class="center">6</td>
                                                            <td class="center">A</td>
                                                        </tr>
                                                        <tr id="7" class="gradeA">
                                                            <td class="editable">Gecko</td>
                                                            <td class="editable">Firefox 1.0</td>
                                                            <td class="editable">Win 98+ / OSX.2+</td>
                                                            <td class="center">1.7</td>
                                                            <td class="center">A</td>
                                                        </tr>
                                                        <tr id="8" class="gradeA">
                                                            <td class="editable">Gecko</td>
                                                            <td class="editable">Firefox 1.5</td>
                                                            <td class="editable">Win 98+ / OSX.2+</td>
                                                            <td class="center">1.8</td>
                                                            <td class="center">A</td>
                                                        </tr>
                                                        <tr id="9" class="gradeA">
                                                            <td class="editable">Gecko</td>
                                                            <td class="editable">Firefox 2.0</td>
                                                            <td class="editable">Win 98+ / OSX.2+</td>
                                                            <td class="center">1.8</td>
                                                            <td class="center">A</td>
                                                        </tr>
                                                        <tr id="10" class="gradeA">
                                                            <td class="editable">Gecko</td>
                                                            <td class="editable">Firefox 3.0</td>
                                                            <td class="editable">Win 2k+ / OSX.3+</td>
                                                            <td class="center">1.9</td>
                                                            <td class="center">A</td>
                                                        </tr>
                                                        <tr id="11" class="gradeA">
                                                            <td class="editable">Gecko</td>
                                                            <td class="editable">Camino 1.0</td>
                                                            <td class="editable">OSX.2+</td>
                                                            <td class="center">1.8</td>
                                                            <td class="center">A</td>
                                                        </tr>
                                                        <tr id="12" class="gradeA">
                                                            <td class="editable">Gecko</td>
                                                            <td class="editable">Camino 1.5</td>
                                                            <td class="editable">OSX.3+</td>
                                                            <td class="center">1.8</td>
                                                            <td class="center">A</td>
                                                        </tr>
                                                        <tr id="13" class="gradeA">
                                                            <td class="editable">Gecko</td>
                                                            <td class="editable">Netscape 7.2</td>
                                                            <td class="editable">Win 95+ / Mac OS 8.6-9.2</td>
                                                            <td class="center">1.7</td>
                                                            <td class="center">A</td>
                                                        </tr>
                                                        <tr id="14" class="gradeA">
                                                            <td class="editable">Gecko</td>
                                                            <td class="editable">Netscape Browser 8</td>
                                                            <td class="editable">Win 98SE+</td>
                                                            <td class="center">1.7</td>
                                                            <td class="center">A</td>
                                                        </tr>
                                                        <tr id="15" class="gradeA">
                                                            <td class="editable">Gecko</td>
                                                            <td class="editable">Netscape Navigator 9</td>
                                                            <td class="editable">Win 98+ / OSX.2+</td>
                                                            <td class="center">1.8</td>
                                                            <td class="center">A</td>
                                                        </tr>
                                                        <tr id="16" class="gradeA">
                                                            <td class="editable">Gecko</td>
                                                            <td class="editable">Mozilla 1.0</td>
                                                            <td class="editable">Win 95+ / OSX.1+</td>
                                                            <td class="center">1</td>
                                                            <td class="center">A</td>
                                                        </tr>
                                                        <tr id="17" class="gradeA">
                                                            <td class="editable">Gecko</td>
                                                            <td class="editable">Mozilla 1.1</td>
                                                            <td class="editable">Win 95+ / OSX.1+</td>
                                                            <td class="center">1.1</td>
                                                            <td class="center">A</td>
                                                        </tr>
                                                        <tr id="18" class="gradeA">
                                                            <td class="editable">Gecko</td>
                                                            <td class="editable">Mozilla 1.2</td>
                                                            <td class="editable">Win 95+ / OSX.1+</td>
                                                            <td class="center">1.2</td>
                                                            <td class="center">A</td>
                                                        </tr>
                                                        <tr id="19" class="gradeA">
                                                            <td class="editable">Gecko</td>
                                                            <td class="editable">Mozilla 1.3</td>
                                                            <td class="editable">Win 95+ / OSX.1+</td>
                                                            <td class="center">1.3</td>
                                                            <td class="center">A</td>
                                                        </tr>
                                                        <tr id="20" class="gradeA">
                                                            <td class="editable">Gecko</td>
                                                            <td class="editable">Mozilla 1.4</td>
                                                            <td class="editable">Win 95+ / OSX.1+</td>
                                                            <td class="center">1.4</td>
                                                            <td class="center">A</td>
                                                        </tr>
                                                        <tr id="21" class="gradeA">
                                                            <td class="editable">Gecko</td>
                                                            <td class="editable">Mozilla 1.5</td>
                                                            <td class="editable">Win 95+ / OSX.1+</td>
                                                            <td class="center">1.5</td>
                                                            <td class="center">A</td>
                                                        </tr>
                                                        <tr id="22" class="gradeA">
                                                            <td class="editable">Gecko</td>
                                                            <td class="editable">Mozilla 1.6</td>
                                                            <td class="editable">Win 95+ / OSX.1+</td>
                                                            <td class="center">1.6</td>
                                                            <td class="center">A</td>
                                                        </tr>
                                                        <tr id="23" class="gradeA">
                                                            <td class="editable">Gecko</td>
                                                            <td class="editable">Mozilla 1.7</td>
                                                            <td class="editable">Win 98+ / OSX.1+</td>
                                                            <td class="center">1.7</td>
                                                            <td class="center">A</td>
                                                        </tr>
                                                        <tr id="24" class="gradeA">
                                                            <td class="editable">Gecko</td>
                                                            <td class="editable">Mozilla 1.8</td>
                                                            <td class="editable">Win 98+ / OSX.1+</td>
                                                            <td class="center">1.8</td>
                                                            <td class="center">A</td>
                                                        </tr>
                                                        <tr id="25" class="gradeA">
                                                            <td class="editable">Gecko</td>
                                                            <td class="editable">Seamonkey 1.1</td>
                                                            <td class="editable">Win 98+ / OSX.2+</td>
                                                            <td class="center">1.8</td>
                                                            <td class="center">A</td>
                                                        </tr>
                                                        <tr id="26" class="gradeA">
                                                            <td class="editable">Gecko</td>
                                                            <td class="editable">Epiphany 2.20</td>
                                                            <td class="editable">Gnome</td>
                                                            <td class="center">1.8</td>
                                                            <td class="center">A</td>
                                                        </tr>
                                                        <tr id="27" class="gradeA">
                                                            <td class="editable">Webkit</td>
                                                            <td class="editable">Safari 1.2</td>
                                                            <td class="editable">OSX.3</td>
                                                            <td class="center">125.5</td>
                                                            <td class="center">A</td>
                                                        </tr>
                                                        <tr id="28" class="gradeA">
                                                            <td class="editable">Webkit</td>
                                                            <td class="editable">Safari 1.3</td>
                                                            <td class="editable">OSX.3</td>
                                                            <td class="center">312.8</td>
                                                            <td class="center">A</td>
                                                        </tr>
                                                        <tr id="29" class="gradeA">
                                                            <td class="editable">Webkit</td>
                                                            <td class="editable">Safari 2.0</td>
                                                            <td class="editable">OSX.4+</td>
                                                            <td class="center">419.3</td>
                                                            <td class="center">A</td>
                                                        </tr>
                                                        <tr id="30" class="gradeA">
                                                            <td class="editable">Webkit</td>
                                                            <td class="editable">Safari 3.0</td>
                                                            <td class="editable">OSX.4+</td>
                                                            <td class="center">522.1</td>
                                                            <td class="center">A</td>
                                                        </tr>
                                                        <tr id="31" class="gradeA">
                                                            <td class="editable">Webkit</td>
                                                            <td class="editable">OmniWeb 5.5</td>
                                                            <td class="editable">OSX.4+</td>
                                                            <td class="center">420</td>
                                                            <td class="center">A</td>
                                                        </tr>
                                                        <tr id="32" class="gradeA">
                                                            <td class="editable">Webkit</td>
                                                            <td class="editable">iPod Touch / iPhone</td>
                                                            <td class="editable">iPod</td>
                                                            <td class="center">420.1</td>
                                                            <td class="center">A</td>
                                                        </tr>
                                                        <tr id="33" class="gradeA">
                                                            <td class="editable">Webkit</td>
                                                            <td class="editable">S60</td>
                                                            <td class="editable">S60</td>
                                                            <td class="center">413</td>
                                                            <td class="center">A</td>
                                                        </tr>
                                                        <tr id="34" class="gradeA">
                                                            <td class="editable">Presto</td>
                                                            <td class="editable">Opera 7.0</td>
                                                            <td class="editable">Win 95+ / OSX.1+</td>
                                                            <td class="center">-</td>
                                                            <td class="center">A</td>
                                                        </tr>
                                                        <tr id="35" class="gradeA">
                                                            <td class="editable">Presto</td>
                                                            <td class="editable">Opera 7.5</td>
                                                            <td class="editable">Win 95+ / OSX.2+</td>
                                                            <td class="center">-</td>
                                                            <td class="center">A</td>
                                                        </tr>
                                                        <tr id="36" class="gradeA">
                                                            <td class="editable">Presto</td>
                                                            <td class="editable">Opera 8.0</td>
                                                            <td class="editable">Win 95+ / OSX.2+</td>
                                                            <td class="center">-</td>
                                                            <td class="center">A</td>
                                                        </tr>
                                                        <tr id="37" class="gradeA">
                                                            <td class="editable">Presto</td>
                                                            <td class="editable">Opera 8.5</td>
                                                            <td class="editable">Win 95+ / OSX.2+</td>
                                                            <td class="center">-</td>
                                                            <td class="center">A</td>
                                                        </tr>
                                                        <tr id="38" class="gradeA">
                                                            <td class="editable">Presto</td>
                                                            <td class="editable">Opera 9.0</td>
                                                            <td class="editable">Win 95+ / OSX.3+</td>
                                                            <td class="center">-</td>
                                                            <td class="center">A</td>
                                                        </tr>
                                                        <tr id="39" class="gradeA">
                                                            <td class="editable">Presto</td>
                                                            <td class="editable">Opera 9.2</td>
                                                            <td class="editable">Win 88+ / OSX.3+</td>
                                                            <td class="center">-</td>
                                                            <td class="center">A</td>
                                                        </tr>
                                                        <tr id="40" class="gradeA">
                                                            <td class="editable">Presto</td>
                                                            <td class="editable">Opera 9.5</td>
                                                            <td class="editable">Win 88+ / OSX.3+</td>
                                                            <td class="center">-</td>
                                                            <td class="center">A</td>
                                                        </tr>
                                                        <tr id="41" class="gradeA">
                                                            <td class="editable">Presto</td>
                                                            <td class="editable">Opera for Wii</td>
                                                            <td class="editable">Wii</td>
                                                            <td class="center">-</td>
                                                            <td class="center">A</td>
                                                        </tr>
                                                        <tr id="42" class="gradeA">
                                                            <td class="editable">Presto</td>
                                                            <td class="editable">Nokia N800</td>
                                                            <td class="editable">N800</td>
                                                            <td class="center">-</td>
                                                            <td class="center">A</td>
                                                        </tr>
                                                        <tr id="43" class="gradeA">
                                                            <td class="editable">Presto</td>
                                                            <td class="editable">Nintendo DS browser</td>
                                                            <td class="editable">Nintendo DS</td>
                                                            <td class="center">8.5</td>
                                                            <td class="center">C/A<sup>1</sup></td>
                                                        </tr>
                                                        <tr id="44" class="gradeC">
                                                            <td class="editable">KHTML</td>
                                                            <td class="editable">Konqureror 3.1</td>
                                                            <td class="editable">KDE 3.1</td>
                                                            <td class="center">3.1</td>
                                                            <td class="center">C</td>
                                                        </tr>
                                                        <tr id="45" class="gradeA">
                                                            <td class="editable">KHTML</td>
                                                            <td class="editable">Konqureror 3.3</td>
                                                            <td class="editable">KDE 3.3</td>
                                                            <td class="center">3.3</td>
                                                            <td class="center">A</td>
                                                        </tr>
                                                        <tr id="46" class="gradeA">
                                                            <td class="editable">KHTML</td>
                                                            <td class="editable">Konqureror 3.5</td>
                                                            <td class="editable">KDE 3.5</td>
                                                            <td class="center">3.5</td>
                                                            <td class="center">A</td>
                                                        </tr>
                                                        <tr id="47" class="gradeX">
                                                            <td class="editable">Tasman</td>
                                                            <td class="editable">Internet Explorer 4.5</td>
                                                            <td class="editable">Mac OS 8-9</td>
                                                            <td class="center">-</td>
                                                            <td class="center">X</td>
                                                        </tr>
                                                        <tr id="48" class="gradeC">
                                                            <td class="editable">Tasman</td>
                                                            <td class="editable">Internet Explorer 5.1</td>
                                                            <td class="editable">Mac OS 7.6-9</td>
                                                            <td class="center">1</td>
                                                            <td class="center">C</td>
                                                        </tr>
                                                        <tr id="49" class="gradeC">
                                                            <td class="editable">Tasman</td>
                                                            <td class="editable">Internet Explorer 5.2</td>
                                                            <td class="editable">Mac OS 8-X</td>
                                                            <td class="center">1</td>
                                                            <td class="center">C</td>
                                                        </tr>
                                                        <tr id="50" class="gradeA">
                                                            <td class="editable">Misc</td>
                                                            <td class="editable">NetFront 3.1</td>
                                                            <td class="editable">Embedded devices</td>
                                                            <td class="center">-</td>
                                                            <td class="center">C</td>
                                                        </tr>
                                                        <tr id="51" class="gradeA">
                                                            <td class="editable">Misc</td>
                                                            <td class="editable">NetFront 3.4</td>
                                                            <td class="editable">Embedded devices</td>
                                                            <td class="center">-</td>
                                                            <td class="center">A</td>
                                                        </tr>
                                                        <tr id="52" class="gradeX">
                                                            <td class="editable">Misc</td>
                                                            <td class="editable">Dillo 0.8</td>
                                                            <td class="editable">Embedded devices</td>
                                                            <td class="center">-</td>
                                                            <td class="center">X</td>
                                                        </tr>
                                                        <tr id="53" class="gradeX">
                                                            <td class="editable">Misc</td>
                                                            <td class="editable">Links</td>
                                                            <td class="editable">Text only</td>
                                                            <td class="center">-</td>
                                                            <td class="center">X</td>
                                                        </tr>
                                                        <tr id="54" class="gradeX">
                                                            <td class="editable">Misc</td>
                                                            <td class="editable">Lynx</td>
                                                            <td class="editable">Text only</td>
                                                            <td class="center">-</td>
                                                            <td class="center">X</td>
                                                        </tr>
                                                        <tr id="55" class="gradeC">
                                                            <td class="editable">Misc</td>
                                                            <td class="editable">IE Mobile</td>
                                                            <td class="editable">Windows Mobile 6</td>
                                                            <td class="center">-</td>
                                                            <td class="center">C</td>
                                                        </tr>
                                                        <tr id="56" class="gradeC">
                                                            <td class="editable">Misc</td>
                                                            <td class="editable">PSP browser</td>
                                                            <td class="editable">PSP</td>
                                                            <td class="center">-</td>
                                                            <td class="center">C</td>
                                                        </tr>
                                                        <tr id="57" class="gradeU">
                                                            <td class="editable">Other browsers</td>
                                                            <td class="editable">All others</td>
                                                            <td class="editable">-</td>
                                                            <td class="center">-</td>
                                                            <td class="center">U</td>
                                                        </tr>
                                                    </tbody>
                                                    <tfoot>
                                                        <tr>
                                                            <th>Rendering engine</th>
                                                            <th>Browser</th>
                                                            <th>Platform(s)</th>
                                                            <th>Engine version</th>
                                                            <th>CSS grade</th>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                        </div>
                                    </section>
                                </div>
                                <!-- /content -->
                            </div>
                            <!-- /tabs -->
                        </section>
                        <!-- Tabstyle start -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- .row -->

<script src="<?= base_url(); ?>assets/plugins/bower_components/jquery-datatables-editable/jquery.dataTables.js"></script>
<script src="<?= base_url(); ?>assets/plugins/bower_components/tiny-editable/mindmup-editabletable.js"></script>
<script src="<?= base_url(); ?>assets/plugins/bower_components/sidebar-nav/dist/sidebar-nav.min.js"></script>
<script>
    let oldValue = '';

    let table = $('#editable-datatable').DataTable({
        paging: true,
        ordering: false
    });

    // ===============================
    // ADD ROW
    // ===============================

    $('#add-row').on('click', function() {

        let rowNode = table.row.add([
            '',
            '',
            '',
            '',
            '',
            ''
        ]).draw(false).node();

        $(rowNode)
            .addClass('row-new')
            .attr('data-id', '');

        let index = table.rows().count();

        $(rowNode).html(`
            <td class="editable">${index}</td>

            <td class="editable"
                data-field="kode"
                data-type="text"></td>

            <td class="editable"
                data-field="nama"
                data-type="text"></td>

            <td class="editable"
                data-field="qty"
                data-type="number">0</td>

            <td class="editable"
                data-field="harga"
                data-type="number">0</td>

            <td class="text-center">
                <button class="btn btn-danger btn-sm delete-row action-btn">
                    <i class="fa fa-trash"></i>
                </button>
            </td>
        `);

        $(rowNode).find('td.editable:first').click();
    });

    // ===============================
    // EDIT CELL
    // ===============================

    $(document).on('click', 'td.editable', function() {

        if ($(this).hasClass('editing')) {
            return;
        }

        let td = $(this);

        oldValue = td.text().trim();

        let type = td.data('type');

        td.addClass('editing');

        td.html(`
            <input type="${type}"
                   class="cell-input"
                   value="${oldValue}">
        `);

        td.find('input').focus().select();
    });

    // ===============================
    // KEYBOARD
    // ===============================

    $(document).on('keydown', '.cell-input', function(e) {

        let input = $(this);
        let td = input.closest('td');

        // ESC
        if (e.keyCode == 27) {

            td.removeClass('editing');
            td.html(oldValue);

            return;
        }

        // ENTER
        if (e.keyCode == 13) {

            e.preventDefault();

            saveCell(td, input.val());
        }

        // TAB
        if (e.keyCode == 9) {

            e.preventDefault();

            saveCell(td, input.val(), true);
        }

    });

    // ===============================
    // BLUR
    // ===============================

    $(document).on('blur', '.cell-input', function() {

        let input = $(this);
        let td = input.closest('td');

        if (td.hasClass('editing')) {
            saveCell(td, input.val());
        }

    });

    // ===============================
    // SAVE CELL
    // ===============================

    function saveCell(td, value, moveNext = false) {
        let tr = td.closest('tr');

        let id = tr.data('id');
        let field = td.data('field');
        let type = td.data('type');

        if (type == 'number') {

            if (isNaN(value) || value == '') {

                td.addClass('error');

                setTimeout(() => {
                    td.removeClass('error');
                }, 1000);

                td.html(oldValue);
                td.removeClass('editing');

                return;
            }
        }

        let rowData = {
            id: id,
            field: field,
            value: value,

            kode: tr.find('[data-field="kode"]').text().trim(),
            nama: tr.find('[data-field="nama"]').text().trim(),
            qty: tr.find('[data-field="qty"]').text().trim(),
            harga: tr.find('[data-field="harga"]').text().trim()
        };

        rowData[field] = value;

        $.ajax({
            url: '<?= base_url('master/save_row'); ?>',
            type: 'POST',
            dataType: 'JSON',
            data: rowData,

            success: function(res) {

                td.removeClass('editing');

                if (res.status) {

                    tr.attr('data-id', res.id);

                    td.html(value);

                    td.addClass('saved');

                    setTimeout(() => {
                        td.removeClass('saved');
                    }, 1000);

                    if (moveNext) {

                        moveToNextCell(td);
                    }

                } else {

                    td.html(oldValue);

                    alert(res.message);
                }
            },

            error: function() {

                td.removeClass('editing');

                td.html(oldValue);

                alert('Server Error');
            }
        });
    }

    // ===============================
    // MOVE NEXT CELL
    // ===============================

    function moveToNextCell(td) {
        let next = td.nextAll('.editable:first');

        if (next.length) {
            next.click();
        }
    }

    // ===============================
    // DELETE ROW
    // ===============================

    $(document).on('click', '.delete-row', function() {

        if (!confirm('Hapus data?')) {
            return;
        }

        let tr = $(this).closest('tr');

        let id = tr.data('id');

        if (id != '') {

            $.ajax({
                url: '<?= base_url('master/delete_row'); ?>',
                type: 'POST',
                data: {
                    id: id
                }
            });
        }

        table.row(tr).remove().draw();
    });
    (function() {
        [].slice.call(document.querySelectorAll('.sttabs')).forEach(function(el) {
            new CBPFWTabs(el);
        });
    })();
    $(document).ready(function() {
        datatablemod('#tabledata', base_url + '<?= $folder; ?>/Cform/data/<?= $dfrom . '/' . $dto; ?>');
        $('#dfrom').datepicker({
            format: "dd-mm-yyyy",
            viewMode: "months",
            minViewMode: "months",
            autoclose: true
        });

        $('#dto').datepicker({
            format: "dd-mm-yyyy",
            viewMode: "months",
            minViewMode: "months",
            autoclose: true
        });

        $("#dfrom").change(function() {
            if (dfrom != null && dto != null) {
                if (dfrom > dto) {
                    swal('Tanggal Mulai Tidak Boleh Lebih Besar Dari Tanggal Sampai!!!');
                    $('#dfrom').val('');
                }
            }
        });

        $("#dto").change(function() {
            if (dfrom != null && dto != null) {
                if (dfrom > dto) {
                    swal('Tanggal Sampai Tidak Boleh Lebih Kecil Dari Tanggal Mulai!!!');
                    $('#dto').val('');
                }
            }
        });

        // $('#mainTable').editableTableWidget().numericInputExample().find('td:first').focus();
        // $('#editable-datatable').editableTableWidget().numericInputExample().find('td:first').focus();
    });
</script>