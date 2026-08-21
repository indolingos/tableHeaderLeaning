<style>
    .menu-group {
        margin-bottom: 20px;
    }
    .menu-group-title {
        font-weight: bold;
        margin-bottom: 8px;
        font-size: 15px;
    }
    .menu-item {
        display: inline-block;
        margin-right: 20px;
        margin-bottom: 6px;
    }
</style>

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

                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-4">
                                <label for="e_question">Pertanyaan</label>
                                <textarea type="text" name="e_question" id="e_question" value="" class="form-control input-sm" placeholder="Pertanyaan" required></textarea>
                            </div>
                            
                            <div class="col-md-4">
                                <label for="e_answer">Jawaban</label>
                                <textarea type="text" name="e_answer" id="e_answer" value="" class="form-control input-sm" placeholder="Jawaban" required></textarea>
                            </div>

                            <div class="col-md-4">
                                <label for="e_keyword">Kata Kunci</label>
                                <input type="text" name="e_keyword" id="e_keyword" value="" class="form-control input-sm" placeholder="Kata Kunci" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="row">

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

                            <?php foreach ($parentNameMap as $pid => $pname): ?>

                                <?php
                                // Ambil child level 1
                                $level1 = $children[$pid] ?? [];

                                // Ambil child FAQ yang tidak punya submenu
                                $validChild = [];
                                foreach ($level1 as $c) {
                                    $childId = $c->i_menu;
                                    $hasSub  = !empty($children[$childId]); // apakah punya sub menu

                                    if ($c->f_faq && !$hasSub) {
                                        $validChild[] = $c;
                                    }
                                }

                                // Jika tidak ada child valid → skip parent
                                if (empty($validChild)) continue;
                                ?>

                                <div class="col-md-12">
                                    <div class="menu-group">

                                        <div class="menu-group-title">
                                            <?= $pname ?>
                                        </div>

                                        <?php foreach ($validChild as $c): ?>
                                            <div class="menu-item">
                                                <input
                                                    type="checkbox"
                                                    name="menu[]"
                                                    value="<?= $c->i_menu ?>"
                                                    id="m<?= $c->i_menu ?>"
                                                >
                                                <label for="m<?= $c->i_menu ?>">
                                                    <?= $c->e_menu ?>
                                                </label>
                                            </div>
                                        <?php endforeach; ?>

                                    </div>
                                </div>

                            <?php endforeach; ?>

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
                </form>
            </div>
        </div>
    </div>
</div>