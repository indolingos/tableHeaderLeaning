<style type="text/css">
    .pudding {
        padding-left: 3px;
        padding-right: 3px;
    }

    .toggle-button-cover {
        display: table-cell;
        position: relative;
        width: 125px;
        box-sizing: border-box;
    }

    .button-cover {
        height: 30px;
        margin: 2px;
        background-color: #fff;
        box-shadow: 0 10px 20px -8px #c5d6d6;
        border-radius: 4px;
    }

    .button-cover:before {
        counter-increment: button-counter;
        content: counter(button-counter);
        position: absolute;
        right: 0;
        bottom: 0;
        color: #d7e3e3;
        font-size: 12px;
        line-height: 1;
        padding: 5px;
    }

    .button-cover,
    .knobs,
    .layer {
        position: absolute;
        top: 0;
        right: 0;
        bottom: 0;
        left: 0;
    }

    .button {
        position: relative;
        top: 50%;
        width: 120px;
        height: 36px;
        margin: -20px auto 0 auto;
        overflow: hidden;
    }

    .button.r,
    .button.r .layer {
        border-radius: 100px;
    }

    .button.b2 {
        border-radius: 2px;
    }

    .checkbox {
        position: relative;
        width: 100%;
        height: 100%;
        padding: 0;
        margin: 0;
        opacity: 0;
        cursor: pointer;
        z-index: 3;
    }

    .knobs {
        z-index: 2;
    }

    .layer {
        width: 100%;
        background-color: #ebf7fc;
        transition: 0.3s ease all;
        z-index: 1;
    }

    /* Button 10 */
    #button-10 .knobs:before,
    #button-10 .knobs:after,
    #button-10 .knobs span {
        position: absolute;
        width: 54px;
        height: 50px;
        font-size: 10px;
        font-weight: bold;
        text-align: center;
        line-height: 1;
        padding: 9px 0px 9px 0px;
        border-radius: 2px;
        transition: 0.3s ease all;
    }

    #button-10 .knobs:before {
        content: '';
        left: 0px;
        background-color: #03A9F4;
    }

    #button-10 .knobs.jasa:before {
        content: '';
        left: 0px;
        background-color: #03A9F4;
    }

    #button-10 .knobs:after {
        content: 'Dark Mode';
        right: 1px;
        color: #4e4e4e;
    }

    #button-10 .knobs.jasa:after {
        content: 'Ya';
        right: 1px;
        color: #4e4e4e;
    }

    #button-10 .knobs span {
        display: inline-block;
        left: 0px;
        color: #fff;
        z-index: 1;
    }

    #button-10 .knobs.jasa span {
        display: inline-block;
        left: 0px;
        color: #fff;
        z-index: 1;
    }

    #button-10 .checkbox:checked+.knobs span {
        color: #4e4e4e;
    }

    #button-10 .checkbox:checked+.knobs:before {
        left: 65px;
        background-color: #F44336;
    }

    #button-10 .checkbox:checked+.knobs.jasa:before {
        left: 65px;
        background-color: #03A9F4;
    }

    #button-10 .checkbox:checked+.knobs:after {
        color: #fff;
    }

    #button-10 .checkbox:checked~.layer {
        background-color: #fcebeb;
    }

    #button-100 .knobs:before,
    #button-100 .knobs:after,
    #button-100 .knobs span {
        position: absolute;
        width: 54px;
        height: 50px;
        font-size: 10px;
        font-weight: bold;
        text-align: center;
        line-height: 1;
        padding: 9px 0px 9px 0px;
        border-radius: 2px;
        transition: 0.3s ease all;
    }

    #button-100 .knobs:before {
        content: '';
        left: 0px;
        background-color: #03A9F4;
    }

    #button-100 .knobs:after {
        content: 'Ya';
        right: 1px;
        color: #4e4e4e;
    }

    #button-100 .knobs span {
        display: inline-block;
        left: 0px;
        color: #fff;
        z-index: 1;
    }

    #button-100 .checkbox:checked+.knobs span {
        color: #4e4e4e;
    }

    #button-100 .checkbox:checked+.knobs:before {
        left: 65px;
        background-color: #F44336;
    }

    #button-100 .checkbox:checked+.knobs:after {
        color: #fff;
    }

    #button-100 .checkbox:checked~.layer {
        background-color: #fcebeb;
    }

    /* .panel-body {
        height: 512px !important;
    } */
</style>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-list"></i> <?= $title; ?></div>
            <!-- draw.io diagram -->
            <div class="panel-body table-responsive">
                <?= $this->pquery->form_remote_tag(array('url' => site_url($folder . '/cform'), 'update' => '#main', 'type' => 'post', 'class' => 'form-horizontal', 'id' => 'formThrottle')); ?>
                <div class="row">
                    <label class="col-md-1">Diagram Mode: </label>
                    <div class="col-md-1 justify-content-between">
                        <div class="toggle-button-cover mb-5">
                            <div class="button-cover">
                                <div class="button b2" id="button-10">
                                    <input type="checkbox" class="checkbox" id="mode" name="mode" onchange="setLabelButton(this)" <?= ($mode == 'dark') ? 'checked' : '' ?>>
                                    <div class="knobs">
                                        <span>Light Mode</span>
                                    </div>
                                    <div class="layer"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" id="submit" class="btn btn-info"><i class="fa fa-search"></i>&nbsp;&nbsp;Go <span class="span-mode"><?= ucfirst($mode) ?></span></button>
                    </div>
                </div>
                </form>

                <div class="row justify-content-center">
                    <div class="col-md graph-flowchart">
                        <br>
                        <div class="mxgraph flowchart" style="max-width:100%;border:1px solid transparent;" data-mxgraph="{&quot;highlight&quot;:&quot;#0000ff&quot;,&quot;nav&quot;:true,&quot;resize&quot;:true,&quot;dark-mode&quot;:&quot;<?= $mode ?>&quot;,&quot;toolbar&quot;:&quot;layers tags lightbox&quot;,&quot;url&quot;:&quot;https://drive.google.com/uc?id=1YUKqvg8uvMvaqhbdnn3CfC73rWKXFtSw&amp;export=download&quot;}"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- <script type="text/javascript" src="https://viewer.diagrams.net/embed2.js?&fetch=https%3A%2F%2Fdrive.google.com%2Fuc%3Fid%3D1YUKqvg8uvMvaqhbdnn3CfC73rWKXFtSw%26export%3Ddownload"></script> -->
<script>
    $(document).ready(function() {
        var $this = $('.panel');

        $.ajax({
            url: `https://viewer.diagrams.net/embed2.js?&fetch=https%3A%2F%2Fdrive.google.com%2Fuc%3Fid%3D1YUKqvg8uvMvaqhbdnn3CfC73rWKXFtSw%26export%3Ddownload`,
            dataType: 'jsonp',
            beforeSend: () => {
                blockUI($this);
                $this.addClass('reloading');
            },
            complete: () => {
                unblockUI($this)
                $this.removeClass('reloading');
            },
        })
    })

    function setLabelButton(those) {
        if ($(those).is(':checked')) {
            $(`.span-mode`).text('Dark');
        } else {
            $(`.span-mode`).text('Light');
        }
    }
    // Block UI Helper
    function blockUI($el) {
        $el.block({
            message: '',
            css: {
                border: 'none',
                padding: '0px',
                backgroundColor: 'none'
            },
            overlayCSS: {
                backgroundColor: '#fff',
                opacity: .3,
                cursor: 'wait'
            }
        });
    }

    function unblockUI($el) {
        $el.unblock();
    }
</script>