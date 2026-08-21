<head>
    <link href="<?= base_url(); ?>assets/Maps/leaflet/leaflet.css" rel="stylesheet" type="text/css">
    <link href="<?= base_url(); ?>assets/Maps/leaflet/Control.FullScreen.css" rel="stylesheet" type="text/css">
    <link href="<?= base_url(); ?>assets/Maps/leaflet/geosearch.css" rel="stylesheet" type="text/css">

    <style>
        #leaflet_groups_controls {
            width: 100%;
            height: 200px;
            border-radius: 8px;
        }
    </style>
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
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="col-md-12">
                                    <div class="map-container" id="leaflet_groups_controls"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-md-6">
                                        <label for="e_customer_sps_latitude">Latitude </label>
                                        <input type="text" name="e_customer_sps_latitude" id="e_customer_sps_latitude" value="<?= $data->e_customer_sps_latitude ?>" class="form-control input-sm" placeholder="Latitude" required>
                                    </div>
                                    <div class="col-md-6 mt-2">
                                        <label for="e_customer_sps_longitude">Longitude</label>
                                        <input type="text" name="e_customer_sps_longitude" id="e_customer_sps_longitude" value="<?= $data->e_customer_sps_longitude ?>" class="form-control input-sm" placeholder="Longitude" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <span class="text-danger fst-italic">*Jika menggunakan maps di samping kiri, harap di cek kembali, dikarenakan data yang diambil dari maps tidak selalu akurat</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-4">
                                <label for="i_customer_sps_id">Kode SPS</label>
                                <input type="hidden" id="id" name="id" class="form-control input-sm" placeholder="Nama Pelanggan" value="<?= $data->id ?>" readonly>
                                <input type="text" name="i_customer_sps_id" id="i_customer_sps_id" value="<?= $data->i_customer_sps_id ?>" class="form-control input-sm" placeholder="Nama Pelanggan" required>
                            </div>
                            <div class="col-md-4">
                                <label for="e_customer_sps_name">Nama Pelanggan</label>
                                <input type="text" name="e_customer_sps_name" id="e_customer_sps_name" value="<?= $data->e_customer_sps_name ?>" class="form-control input-sm" placeholder="Type Pelanggan" required>
                            </div>
                            <div class="col-md-4">
                                <label for="e_customer_sps_owner">Pemilik/Owner</label>
                                <input type="text" name="e_customer_sps_owner" id="e_customer_sps_owner" value="<?= $data->e_customer_sps_owner ?>"  class="form-control input-sm" placeholder="Type Pelanggan" required>
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-md-3">
                                <label for="e_customer_type">Type Pelanggan</label>
                                <input type="text" name="e_customer_type" id="e_customer_type" value="<?= $data->e_customer_type ?>" class="form-control input-sm" placeholder="Type Pelanggan (Baby Shop/Grosir/Detail etc)" required>
                            </div>
                            <div class="col-md-3">
                                <label for="e_customer_sps_email">Email</label>
                                <input type="text" name="e_customer_sps_email" id="e_customer_sps_email" value="<?= $data->e_customer_sps_email ?>" class="form-control input-sm" placeholder="Email Pelanggan" required>
                            </div>
                            <div class="col-md-3">
                                <label for="e_customer_sps_whatsapp">No Whatsapp</label>
                                <input type="text" name="e_customer_sps_whatsapp" id="e_customer_sps_whatsapp" value="<?= $data->e_customer_sps_whatsapp ?>" class="form-control input-sm" placeholder="No Whatsapp Pelanggan" oninput="this.value = this.value.replace(/[^0-9\-]/g, '');" required>
                            </div>
                            <div class="col-md-3">
                                <label for="e_customer_sps_phone">No Telp</label>
                                <input type="text" name="e_customer_sps_phone" id="e_customer_sps_phone" value="<?= $data->e_customer_sps_phone ?>" class="form-control input-sm" placeholder="No Telp Pelanggan" oninput="this.value = this.value.replace(/[^0-9\-]/g, '');" required>
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-md-6">
                                <label for="e_customer_sps_address">Alamat Pelanggan</label>
                                <textarea class="form-control input-sm" name="e_customer_sps_address" id="e_customer_sps_address" placeholder="Alamat Pelanggan" required><?= $data->e_customer_sps_address ?></textarea>
                            </div>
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
<script src="<?= base_url(); ?>assets/Maps/leaflet/leaflet.js"></script>
<script src="<?= base_url(); ?>assets/Maps/leaflet/Control.FullScreen.js"></script>
<script src="<?= base_url(); ?>assets/Maps/leaflet/bundle.min.js"></script>
<script>

    const LeafletMaps = function() {
        
        var map;
        var marker;

        const _leafletMapGroupsControls = function() {
            if (typeof leaflet == 'undefined') {
                console.warn('Warning - leaflet.min.js is not loaded.');
                return;
            }

            if (map) {
                map.remove();
            }

            const cities = L.layerGroup();
            // OpenStreetMap layer
            const osm = L.tileLayer('https://portal.dialoguegroup.net/hot/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>',
                className: 'map-leaflet'
            });

            var latitude = document.querySelector('input[name="e_customer_sps_latitude"]').value;
            var longitude = document.querySelector('input[name="e_customer_sps_longitude"]').value;

            var posisimaps = null;
            var posisizoom = null;
            
            if (latitude && longitude) {
                posisimaps = new L.LatLng(latitude, longitude);
                posisizoom = 14;
            } else {
                posisimaps = new L.LatLng(-7.5, 110.0);
                posisizoom = 6;
            }

            map = L.map('leaflet_groups_controls', {
                layers: [osm],
                tap: false,
                center: posisimaps,
                zoom: posisizoom,
                fullscreenControl: true,
                fullscreenControlOptions: {
                    title: 'Show me the fullscreen !',
                    titleCancel: 'Exit fullscreen mode'
                }
            });

            // detect fullscreen toggling
            map.on('enterFullscreen', function () {
                if (window.console) window.console.log('enterFullscreen');
            });
            map.on('exitFullscreen', function () {
                if (window.console) window.console.log('exitFullscreen');
            });

            map.addLayer(cities);

            if (latitude && longitude) {
                marker = L.marker([latitude, longitude]).addTo(map);
            }

            map.on('click', function(e) {
                const { lat, lng } = e.latlng;

                if (marker) {
                    marker.remove();
                }

                marker = L.marker([lat, lng]).addTo(map);

                document.querySelector('input[name="e_customer_sps_latitude"]').value = lat;
                document.querySelector('input[name="e_customer_sps_longitude"]').value = lng;
            });
        };


        return {
            init: function() {
                _leafletMapGroupsControls();
            },
            leafletMapGroupsControls: _leafletMapGroupsControls
        }
        }();

    $(document).ready(function () {
        LeafletMaps.init();
    });

    $("#submit").click(function(event) {
        event.preventDefault();

        let isValid = true;
        $("form [required]").each(function () {
            if ($(this).val().trim() === "") {
                let namaKolom = $("label[for='" + $(this).attr("id") + "']").text().trim();
                swal("Oops!", "Lengkapi Data " + namaKolom, "warning");
                isValid = false;
                return false;
            }
        });

        if (!isValid) return;

        $.ajax({
            type: "POST",
            url: '<?= base_url($folder . '/cform/update/'); ?>',
            data: $("form").serialize(),
            dataType: "json",
            success: function (data) {
                if (data.sukses == true) {
                    swal({
                        title: "Sukses!",
                        text: "Data Customer SPS Berhasil Diperbarui.",
                        type: "success",
                        confirmButtonText: "OK"
                    }, function() {
                        show('<?= $folder;?>/cform','#main');
                    });
                } else {
                    swal("Maaf :(", "Data Customer SPS Gagal Diperbarui :(", "error");
                }
            },
            error: function () {
                alert("Terjadi kesalahan saat menyimpan data.");
            }
        });
    });
</script>