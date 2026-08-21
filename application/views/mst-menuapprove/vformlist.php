<style> 
    /* .btn-grad {background-image: linear-gradient(to right, #DAE2F8 0%, #ffc4c4  51%, #DAE2F8  100%)}
    .btn-grad {
        transition: 0.5s;
        background-size: 200% auto;
    }

    .btn-grad:hover {
        background-position: right center;
        text-decoration: none;
    } */


         .btn-grad {background-image: linear-gradient(to right, #1FA2FF 0%, #12D8FA  51%, #1FA2FF  100%)}
         .btn-grad {
            transition: 0.5s;
            background-size: 200% auto;
            color: white;            
          }

          .btn-grad:hover {
            background-position: right center; /* change the direction of the change here */
            text-decoration: none;
          }
         
</style>
<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-list"></i> 
                <?= $title; ?>
                <?php if(check_role($this->i_menu, 1)){ ?><a href="#" onclick="show('<?= $folder; ?>/cform/tambah/','#main'); return false;" class="btn btn-info btn-sm pull-right"><i
                    class="fa fa-plus"></i> &nbsp;<?= $title; ?></a> 
                <?php } ?>
            </div>            
            <div class="panel-body table-responsive">
                <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th width="2%;">No</th>
                            <th>Nama Menu</th>
                            <th>Nama Level</th>
                            <th>No Urut</th>
                            <th>Nama Department</th>
                            <!-- <th>Action</th> -->
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function () {
        datatablemodgrouping('#tabledata', base_url + '<?= $folder; ?>/Cform/data/');
    });

    // $(document).ready(function () {
    //     var table = $('#tabledata').DataTable();         
    //     table.buttons( '.dt-buttons' ).remove();
    // });

    function refreshview() {
        show('<?= $folder;?>/cform','#main');
    }
</script>