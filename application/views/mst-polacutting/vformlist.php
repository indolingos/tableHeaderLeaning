<div class="row">
    <div class="col-lg-12">
        <div class="panel panel-info">
            <div class="panel-heading"> <i class="fa fa-list"></i> 
                <?= $title; ?>
                <?php  if(check_role($this->i_menu, 1)){ ?>
					<a href="#" onclick="show('<?= $folder; ?>/cform/tambah/','#main'); return false;" class="btn btn-info btn-sm pull-right">
						<i class="fa fa-plus"></i> &nbsp;<?= $title; ?></a>
					<a href="#" onclick="show('<?= $folder; ?>/cform/import/','#main'); return false;" class="btn btn-info btn-sm pull-right">
						<i class="fa fa-upload mr-2"></i>Import</a>
					<a href="#" onclick="show('<?= $folder; ?>/cform/import_rnd/','#main'); return false;" class="btn btn-info btn-sm pull-right">
						<i class="fa fa-upload mr-2"></i>Import (RND)</a>
                <?php } ?>
				<?php if(check_role($this->i_menu, 11)){ ?>
					<a href="#" onclick="show('<?= $folder; ?>/cform/generate_hpp_all/','#main'); return false;" class="btn btn-info btn-sm pull-right">
						<i class="ti-reload"></i> &nbsp;Generate HPP All</a>
                <?php } ?>
            </div>
            <div class="panel-body table-responsive">
                <table id="tabledata" class="display nowrap" cellspacing="0" width="100%">
                    <thead>
                        <tr>
                            <th width="3%">No</th>
                            <th>Marker</th>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>Warna</th>
                            <th>Size</th>
                            <th>Status</th> 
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
<script>
/** overriding function on custom.min.js */
function createTable(table, link, folder, buttons) {
	var t = $(table).DataTable({
		serverSide: true,
		autoWidth: false,
		processing: true,
		ajax: link,
		lengthMenu: [
			[10, 25, 50, 100, -1],
			[10, 25, 50, 100, "All"]
		],
		columnDefs: [
			{
				searchable: false,
				orderable: false,
				targets: [0],
				className: "text-center"
			}
		],
		dom: "lBfrtip",
		buttons: buttons,
		language: {
			decimal: "",
			emptyTable: "Tidak ada data yang tersedia pada tabel ini",
			info: "Menampilkan _START_ Sampai _END_ Dari _TOTAL_ data",
			infoEmpty: "Menampilkan 0 Sampai 0 Dari 0 Data",
			infoFiltered: "(disaring dari _MAX_ data keseluruhan)",
			infoPostFix: "",
			thousands: ".",
			lengthMenu: "<span>Tampilkan</span> _MENU_ Data",
			loadingRecords: "Sedang memproses...",
			processing: "Sedang memproses...",
			search: "Cari:",
			searchPlaceholder: "Cari Data",
			zeroRecords: "Tidak ditemukan data yang sesuai",
			paginate: {
				first: "Pertama",
				last: "Terakhir",
				next: "Selanjutnya",
				previous: "Sebelumnya"
			}
		},
		bStateSave: true,
		fnStateSave: function (oSettings, oData) {
		localStorage.setItem("offersDataTables", JSON.stringify(oData));
		},
		fnStateLoad: function (oSettings) {
		return JSON.parse(localStorage.getItem("offersDataTables"));
		},
	});
	t.on("draw.dt", function () {
		var info = t.page.info();
		t.column(0, {
			search: "applied",
			order: "applied",
			page: "applied"
		})
			.nodes()
			.each(function (cell, i) {
				cell.innerHTML = i + 1 + info.start;
			});
	});
	$("div.dataTables_filter input", t.table().container()).focus();
	/*t.on( 'order.dt search.dt', function () {
			t.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {
				cell.innerHTML = i+1;
			} );
		}).draw();*/
}

    $(document).ready(function () {
        var folder = '<?= $folder;?>';
        const linkdownload = base_url + '<?= $folder; ?>/Cform/';
        // datatablemodd('#tabledata', base_url + '<?= $folder; ?>/Cform/data',folder,download);

        const buttons = [
			{
				text: "<i class='fa fa-download mr-1'></i> Download",
				class: "ml-1",
				action: function (e, dt, node, config) {
					/* alert("Button activated"); */
					window.location.href = linkdownload + "export_1_xlsx";
				}
			},
			{
				text: "<i class='fa fa-download mr-1'></i> Download Gabungan",
				class: "ml-1",
				action: function (e, dt, node, config) {
					/* alert("Button activated"); */
					window.location.href = linkdownload + "export_2";
				}
			},
            {
				text: "<i class='fa fa-download mr-1'></i> Download Template",
				class: "ml-1",
				action: function (e, dt, node, config) {
					/* alert("Button activated"); */
					window.location.href = linkdownload + "export_3";
				}
			}
		];

        createTable('#tabledata', base_url + '<?= $folder; ?>/Cform/data',folder, buttons);
    });

	function status_redaksi(id, folder, id_marker) {
		$.ajax({
			type: "post",
			data: {
				'id': id,
				'id_marker': id_marker
			},
			url: folder + '/cform/status',
			dataType: "json",
			success: function (data) {
				show(folder + '/cform', '#main');
			},
			error: function () {
				show(folder + '/cform', '#main');
			}
		});
	}

	function callback(url) {
		$.ajax({
			type: "post",
			url: url,
			dataType: "json",
			success: function (response) {
				if (response.status == true) {
					swal('Info', "Berhasil generate HPP!", 'success');
				}				
			},
			error: function () {
				console.log('error');
			}
		});
	}

</script>