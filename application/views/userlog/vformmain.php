<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-list"></i> <?= $title; ?>
            </div>

            <div class="panel-body table-responsive">
                <?php echo $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform/view'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal')); ?>
                <div id="pesan"></div>
                <div class="form-group">
                    <label class="col-md-12">Date From</label>
                    <div class="col-sm-12">
                        <input type="text" name="dfrom" id='dfrom' class="form-control date" required="" value="" readonly>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-12">Date To</label>
                    <div class="col-sm-12">
                        <input type="text" name="dto" id="dto" class="form-control date" required="" value="" readonly>
                    </div>
                </div>
                <div class="form-group">
                    <div class="col-sm-offset-3 col-sm-5">
                        <button type="submit" id="submit" class="btn btn-info btn-rounded btn-sm"> <i class="fa fa-plus"></i>&nbsp;&nbsp;View</button>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    $("form").submit(function(event) {
        event.preventDefault();
        $("input").attr("disabled", true);
        $("select").attr("disabled", true);
        $("#submit").attr("disabled", true);
    });
    $(document).ready(function() {
        $(".select2").select2();
        showCalendar('.date');
    });
</script>