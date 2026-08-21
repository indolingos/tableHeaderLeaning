<head>
    <link href="<?= base_url(); ?>assets/hansontable2/handsontable.full.min.css" rel="stylesheet">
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
                <form>
                    <div id="pesan"></div>
                    <div class="col-md-12">
                        <div class="card-body">
                            <div id="handsontable-container"></div>
                        </div>
                    </div>

                    <div class="col-md-12" style="padding-top: 25px;">
                        <button type="button" id="submit" class="btn btn-success btn-rounded btn-sm"> <i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>&nbsp;
                        <button type="button" class="btn btn-inverse btn-rounded btn-sm" onclick="show('<?= $folder;?>/cform','#main')"> <i class="fa fa-arrow-circle-left"></i>&nbsp;&nbsp;Kembali</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="<?= base_url(); ?>assets/hansontable2/handsontable.full.min.js"></script>
<script>

    $(document).ready(function () {
        getData();
    });

    function getData(){
        $.ajax({
            url: "<?= base_url($folder . '/cform/getAllData'); ?>",
            dataType: 'json',
            success: function (response) {
                console.log(response);
                var rowCount = response.data.length + 50;
                initializeHandsontable(rowCount);

                hansontable.loadData([]);

                // SET DATA BRAND KE LIST BRAND UNTUK SELECT2 HANSONTABLE
                listbrand = response.brand.map(item => {
                    return {
                        id: item.brand,
                        text: item.brand
                    };
                });

                listkategori = response.kategori.map(item => {
                    return {
                        id: item.kategori,
                        text: item.kategori
                    };
                });

                listsubkategori = response.sub.map(item => {
                    return {
                        id: item.sub,
                        text: item.sub
                    };
                });

                listseries = response.series.map(item => {
                    return {
                        id: item.series,
                        text: item.series
                    };
                })

                // SET DATA DETAIL KARYAWAN, PELATIH, GROUP KE HANSONTABLE
                response.data.forEach((item, index) => {
                    let id = item.id;
                    let customer_het = item.e_customer_sps_het_name;
                    let brand = item.brand;
                    let kategori = item.kategori;
                    let sub = item.sub;
                    let series = item.series;
                    let harga = item.v_customer_sps_het;

                    hansontable.setDataAtCell(index, 0, id); 
                    hansontable.setDataAtCell(index, 1, customer_het);
                    hansontable.setDataAtCell(index, 2, brand); 
                    hansontable.setDataAtCell(index, 3, kategori); 
                    hansontable.setDataAtCell(index, 4, sub); 
                    hansontable.setDataAtCell(index, 5, series); 
                    hansontable.setDataAtCell(index, 6, harga);
                    hansontable.setDataAtCell(index, 7, harga);
                });
            },
            error: function (jqXHR, textStatus, errorThrown) {
                console.error("AJAX request failed: ", textStatus, errorThrown);
            }
        });
    }

    function initializeHandsontable(rowCount){
        var container = document.getElementById('handsontable-container');
        if (container) {
            var data = Array.from({ length: 100 }, () => ["", "", "", "", "", "", "", ""]);

            // Kustom editor untuk select2
            var customSelect2Editor = Handsontable.editors.TextEditor.prototype.extend();

            customSelect2Editor.prototype.createElements = function () {
                Handsontable.editors.TextEditor.prototype.createElements.apply(this, arguments);

                // Buat elemen select untuk select2
                this.select = document.createElement('select');
                this.select.classList.add('htSelect2Editor');
                this.select.style.width = '100%';
                this.TEXTAREA_PARENT.appendChild(this.select);
            };

            customSelect2Editor.prototype.prepare = function () {
                Handsontable.editors.TextEditor.prototype.prepare.apply(this, arguments);

                $(this.select).empty();

                var list = [];
                if (this.col === 2) {
                    list = listbrand; // Brand
                } else if (this.col === 3) {
                    list = listkategori; // Kategori
                } else if (this.col === 4) {
                    var kategoriValue = this.instance.getDataAtCell(this.row, 3);
                    var kategoriId = kategoriValue ? kategoriValue.split(' - ')[0] : null;

                    // Filter subkategori berdasarkan ID kategori yang sesuai
                    list = listsubkategori.filter(item => {
                        const kategoriIdFromSub = item.text.split(' - ').pop();
                        return kategoriIdFromSub === kategoriId;
                    });
                } else if (this.col === 5) {
                    var brandValue = this.instance.getDataAtCell(this.row, 2);
                    var brandId = brandValue ? brandValue.split(' - ')[0] : null;
                    
                    list = listseries.filter(item => {
                        const brandIdFromSeries = item.text.split(' - ').pop();
                        return brandIdFromSeries === brandId;
                    });
                }

                list.forEach((item) => {
                    $(this.select).append(
                        $('<option>', {
                            value: item.id,
                            text: item.text,
                        })
                    );
                });

                $(this.select).select2({
                    dropdownParent: $('body'),
                    dropdownAutoWidth: true,
                    width: 'resolve'
                }).on('select2:select', (e) => {
                    this.setValue(e.params.data.id);
                    this.cellProperties.textValue = e.params.data.text;
                    this.finishEditing();
                });

                // Atur nilai select sesuai dengan data yang tersimpan di sel
                $(this.select).val(this.cellProperties.instance.getDataAtCell(this.row, this.col)).trigger('change');
            };

            // Fungsi sederhana untuk format angka dengan koma
            function formatNumber(value) {
                if (value === null || value === undefined || value === '') {
                    return '';
                }
                return parseInt(value).toLocaleString('en-US'); // Format angka dengan koma, contoh: 1,000,000
            }

            // Inisialisasi Handsontable
            hansontable = new Handsontable(container, {
                data: data,
                colHeaders: ['ID', 'Nama HET', 'Brand', 'Kategori', 'Sub Kategori', 'Product Series', 'Harga Baru', 'Harga Sekarang'],
                columns: [
                    {
                        data: 0, 
                        type: 'text',
                        className: 'htMiddle',  
                        readOnly: true, 
                        width: 50
                    },
                    {
                        data: 1,  // Kolom Customer HET
                        type: 'text',
                        className: 'htMiddle',  
                        width: 250
                    },
                    {
                        data: 2,  // Kolom Brand
                        editor: customSelect2Editor,
                        className: 'htMiddle',  
                        width: 125
                    },
                    { 
                        data: 3,  // Kolom Kategori
                        editor: customSelect2Editor,
                        className: 'htMiddle',  
                        width: 125
                    },
                    {
                        data: 4,  // Kolom Sub Kategori
                        editor: customSelect2Editor,
                        className: 'htMiddle',  
                        width: 125
                    },
                    { 
                        data: 5,  // Product Series
                        editor: customSelect2Editor,
                        className: 'htMiddle',   
                        width: 150 
                    },
                    { 
                        data: 6,  // Kolom Harga Baru
                        type: 'numeric',
                        className: 'htMiddle',
                        width: 150,
                        renderer: function (instance, td, row, col, prop, value, cellProperties) {
                            Handsontable.renderers.TextRenderer.apply(this, arguments);
                            td.innerHTML = formatNumber(value);  // Format nilai menjadi angka dengan koma
                        }
                    },
                    {
                        data: 7,   // Kolom Harga Sekarang
                        type: 'numeric',
                        className: 'htMiddle',
                        readOnly: true,
                        width: 150,
                        renderer: function (instance, td, row, col, prop, value, cellProperties) {
                            Handsontable.renderers.TextRenderer.apply(this, arguments);
                            td.innerHTML = formatNumber(value);  // Format nilai menjadi angka dengan koma
                        }
                    },
                ],
                height: 500,
                rowHeights: 30, 
                rowHeaders: true,
                filters: true,
                dropdownMenu: true,
                minRows: rowCount,
                width: '100%',
                stretchH: 'all',
            });
        } else {
            console.warn("Handsontable tidak ditemukan!");
        }
    }

    $("#submit").click(function(event) {
        var tableData = hansontable.getData();

        var filteredData = tableData.filter(function(row) {
            return row.some(function(cell) {
                return cell !== null && cell !== "";
            });
        });

        var isValid = filteredData.every(function(row) {
            return row[2] && row[3] && row[4] && row[5];
        });

        if (!isValid) {
            swal("Maaf :(", "Lengkapi Kolom Brand, Kategori, Sub Kategori, dan Product Series", "error");
            return false;
        }

        $.ajax({
            type: "POST",
            url: '<?= base_url($folder . '/cform/simpan/'); ?>',
            data: { data: filteredData },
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
</script>