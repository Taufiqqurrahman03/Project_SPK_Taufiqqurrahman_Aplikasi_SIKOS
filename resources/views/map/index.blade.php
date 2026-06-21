@extends('layouts.app')
@section('page_title', 'Cari Kos Terdekat dengan Rute')
@section('main_content')

<style>
    #map { 
        height: 650px; 
        width: 100%; 
        border-radius: 8px;
    }
    .kos-card {
        cursor: pointer;
        transition: all 0.2s;
    }
    .kos-card:hover {
        background-color: #f8f9fa;
        transform: translateX(5px);
    }
    .kos-card.active {
        background-color: #e3f2fd;
        border-left: 4px solid #2196f3;
    }
    .btn-location {
        position: absolute;
        top: 10px;
        right: 10px;
        z-index: 1000;
    }
</style>

<div class="row">
    <!-- Sidebar Kiri -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5><i class="fas fa-sliders-h"></i> Filter Pencarian</h5>
            </div>
            <div class="card-body">
                <form id="searchForm">
                    <div class="form-group">
                        <label><i class="fas fa-venus-mars"></i> Jenis Kos</label>
                        <select name="jenis_kos" id="jenis_kos" class="form-control" required>
                            <option value="putra">👨 Putra</option>
                            <option value="putri">👩 Putri</option>
                            <option value="campur">👥 Campur (Putra & Putri)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-expand"></i> Radius Pencarian</label>
                        <input type="range" name="radius" id="radius" min="1" max="10" value="3" class="form-control-range" oninput="document.getElementById('radiusText').textContent = this.value + ' km'">
                        <small class="text-muted">Radius: <span id="radiusText">3 km</span></small>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-university"></i> Lokasi Kampus</label>
                        <select name="kampus_id" id="kampus_id" class="form-control">
                            <option value="">-- Pilih Manual --</option>
                            @foreach($kampus as $k)
                                <option value="{{ $k->id }}" data-lat="{{ $k->latitude }}" data-lng="{{ $k->longitude }}">
                                    {{ $k->nama }}
                                </option>
                            @endforeach
                        </select>
                        <button type="button" id="detectLocationBtn" class="btn btn-info btn-block mt-2">
                            <i class="fas fa-location-arrow"></i> Deteksi Lokasi Saya (GPS)
                        </button>
                        <button type="button" id="useManualLocationBtn" class="btn btn-secondary btn-block mt-1" style="display:none;">
                            <i class="fas fa-map-pin"></i> Gunakan Titik di Peta
                        </button>
                    </div>

                    <button type="submit" class="btn btn-success btn-block btn-lg mt-3">
                        <i class="fas fa-search"></i> Cari Kos Terdekat
                    </button>
                    <button type="button" id="resetBtn" class="btn btn-outline-secondary btn-block mt-2">
                        <i class="fas fa-undo"></i> Reset Peta
                    </button>
                </form>
            </div>
        </div>

        <!-- Hasil Pencarian -->
        <div class="card mt-3">
            <div class="card-header bg-warning">
                <h6><i class="fas fa-list"></i> Hasil Pencarian <span id="resultCount" class="badge badge-light"></span></h6>
            </div>
            <div class="card-body p-0" id="hasilPencarian" style="max-height: 400px; overflow-y: auto;">
                <div class="p-4 text-center text-muted">
                    <i class="fas fa-map-marked-alt fa-3x mb-3"></i>
                    <p>Gunakan filter dan klik <strong>Cari Kos Terdekat</strong></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Peta -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-body p-0 position-relative">
                <div id="map"></div>
            </div>
        </div>
    </div>
</div>

@stop

@push('scripts')
<script>
// ============================================
// GLOBAL VARIABLES
// ============================================
var map, routingControl, radiusCircle;
var markers = [];
var currentLocationMarker = null;
var selectedKampusLat = -6.355;
var selectedKampusLng = 106.834;
var selectedKampusName = "Lokasi Terdeteksi";

// ============================================
// INISIALISASI PETA
// ============================================
function initMap(lat, lng, zoom = 15) {
    if (map) {
        map.remove();
    }
    
    map = L.map('map').setView([lat, lng], zoom);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 19
    }).addTo(map);
    
    // Tambahkan marker lokasi kampus/user
    if (currentLocationMarker) {
        map.removeLayer(currentLocationMarker);
    }
    
    currentLocationMarker = L.marker([lat, lng], {
        icon: L.icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-green.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
            shadowSize: [41, 41]
        })
    }).addTo(map)
      .bindPopup('<b>📍 ' + selectedKampusName + '</b><br>Lokasi Kampus / Posisi Anda')
      .openPopup();
}

// ============================================
// DETEKSI LOKASI GPS
// ============================================
$('#detectLocationBtn').click(function() {
    if (!navigator.geolocation) {
        Swal.fire('Error', 'Browser Anda tidak mendukung Geolocation', 'error');
        return;
    }
    
    Swal.fire({
        title: 'Mendeteksi Lokasi...',
        text: 'Mohon izinkan akses lokasi',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    navigator.geolocation.getCurrentPosition(
        function(position) {
            Swal.close();
            
            var lat = position.coords.latitude;
            var lng = position.coords.longitude;
            
            selectedKampusLat = lat;
            selectedKampusLng = lng;
            selectedKampusName = "Lokasi Anda (GPS)";
            
            // Reset dropdown kampus
            $('#kampus_id').val('');
            
            // Pindahkan peta ke lokasi user
            initMap(lat, lng, 15);
            
            // Reverse geocoding untuk dapat alamat
            fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
                .then(res => res.json())
                .then(data => {
                    var address = data.display_name || 'Lokasi tidak diketahui';
                    currentLocationMarker.setPopupContent(
                        '<b>📍 ' + selectedKampusName + '</b><br>' + address
                    );
                });
            
            $('#useManualLocationBtn').show();
            
            Swal.fire('Berhasil', 'Lokasi Anda terdeteksi! Radius pencarian akan berpusat di sini.', 'success');
        },
        function(error) {
            Swal.close();
            var msg = 'Gagal mendeteksi lokasi. ';
            switch(error.code) {
                case error.PERMISSION_DENIED:
                    msg += 'Izin lokasi ditolak. Silakan pilih kampus manual atau izinkan akses lokasi di pengaturan browser.';
                    break;
                case error.POSITION_UNAVAILABLE:
                    msg += 'Informasi lokasi tidak tersedia.';
                    break;
                case error.TIMEOUT:
                    msg += 'Waktu permintaan lokasi habis.';
                    break;
                default:
                    msg += 'Terjadi kesalahan tidak dikenal.';
            }
            Swal.fire('Gagal', msg, 'warning');
        },
        {
            enableHighAccuracy: true,
            timeout: 10000,
            maximumAge: 0
        }
    );
});

// ============================================
// PILIH KAMPUS MANUAL
// ============================================
$('#kampus_id').change(function() {
    var selected = $(this).find('option:selected');
    var lat = selected.data('lat');
    var lng = selected.data('lng');
    
    if (lat && lng) {
        selectedKampusLat = lat;
        selectedKampusLng = lng;
        selectedKampusName = selected.text();
        initMap(lat, lng, 15);
        $('#useManualLocationBtn').hide();
    }
});

// ============================================
// GUNAKAN TITIK DI PETA (KLIK PETA)
// ============================================
$('#useManualLocationBtn').click(function() {
    Swal.fire('Info', 'Klik pada peta untuk memilih lokasi kampus', 'info');
});

// ============================================
// PENCARIAN KOS
// ============================================
$('#searchForm').submit(function(e) {
    e.preventDefault();
    
    var jenisKos = $('#jenis_kos').val();
    var radius = $('#radius').val();
    
    Swal.fire({
        title: 'Mencari Kos...',
        allowOutsideClick: false,
        didOpen: () => Swal.showLoading()
    });
    
    $.ajax({
        url: '{{ route("map.search") }}',
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            jenis_kos: jenisKos,
            radius: radius,
            latitude: selectedKampusLat,
            longitude: selectedKampusLng,
            kampus_name: selectedKampusName
        },
        success: function(response) {
            Swal.close();
            
            // Hapus marker lama
            markers.forEach(m => map.removeLayer(m));
            markers = [];
            
            // Hapus routing lama
            if (routingControl) {
                map.removeControl(routingControl);
            }
            
            // Hapus circle lama
            if (radiusCircle) {
                map.removeLayer(radiusCircle);
            }
            
            // Tambah circle radius
            radiusCircle = L.circle([selectedKampusLat, selectedKampusLng], {
                radius: radius * 1000,
                color: '#007bff',
                fillColor: '#007bff',
                fillOpacity: 0.1,
                weight: 2
            }).addTo(map);
            
            // Render hasil
            var html = '';
            if (response.kos.length > 0) {
                html += '<div class="p-2 bg-light"><strong>Ditemukan ' + response.kos.length + ' kos</strong></div>';
                
                response.kos.forEach(function(kos, index) {
                    var badgeJenis = '';
                    if (kos.jenis_kos == 'putra') badgeJenis = '<span class="badge badge-info">Putra</span>';
                    else if (kos.jenis_kos == 'putri') badgeJenis = '<span class="badge badge-danger">Putri</span>';
                    else badgeJenis = '<span class="badge badge-secondary">Campur</span>';
                    
                    html += '<div class="kos-card p-3 border-bottom" data-id="' + kos.id + '" data-lat="' + kos.latitude + '" data-lng="' + kos.longitude + '">';
                    html += '<div class="d-flex justify-content-between">';
                    html += '<strong>#' + (index+1) + ' ' + kos.nama + '</strong> ' + badgeJenis;
                    html += '</div>';
                    html += '<small class="text-muted">📏 ' + kos.jarak_terhitung + ' km | 💰 Rp' + new Intl.NumberFormat('id-ID').format(kos.harga_sewa) + '/bln</small>';
                    html += '<br><small>' + (kos.alamat || '') + '</small>';
                    html += '<div class="mt-1">';
                    html += '<a href="/kos/' + kos.id + '" class="btn btn-xs btn-info" target="_blank"><i class="fas fa-eye"></i> Detail</a> ';
                    html += '<button class="btn btn-xs btn-success show-route" data-lat="' + kos.latitude + '" data-lng="' + kos.longitude + '" data-name="' + kos.nama + '"><i class="fas fa-route"></i> Rute</button>';
                    html += '</div>';
                    html += '</div>';
                    
                    // Tambah marker kos di peta
                    if (kos.latitude && kos.longitude) {
                        var ikonKos = L.icon({
                            iconUrl: kos.jenis_kos == 'putra' ? 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-blue.png' :
                                     kos.jenis_kos == 'putri' ? 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png' :
                                     'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-grey.png',
                            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-shadow.png',
                            iconSize: [25, 41],
                            iconAnchor: [12, 41],
                            popupAnchor: [1, -34],
                            shadowSize: [41, 41]
                        });
                        
                        var mk = L.marker([kos.latitude, kos.longitude], {icon: ikonKos})
                            .bindPopup(
                                '<b>' + kos.nama + '</b><br>' +
                                'Jarak: ' + kos.jarak_terhitung + ' km<br>' +
                                'Harga: Rp' + new Intl.NumberFormat('id-ID').format(kos.harga_sewa) + '/bln<br>' +
                                '<button class="btn btn-sm btn-success mt-1 route-btn-popup" data-lat="' + kos.latitude + '" data-lng="' + kos.longitude + '" data-name="' + kos.nama + '">📍 Tampilkan Rute</button>'
                            );
                        markers.push(mk);
                        mk.addTo(map);
                    }
                });
            } else {
                html += '<div class="p-4 text-center text-muted"><i class="fas fa-search fa-2x mb-2"></i><p>Tidak ada kos ditemukan dalam radius ' + radius + ' km</p></div>';
            }
            
            $('#hasilPencarian').html(html);
            $('#resultCount').text(response.kos.length);
            
            // Fit map to show all markers
            if (markers.length > 0) {
                var allMarkers = [currentLocationMarker, ...markers];
                var group = L.featureGroup(allMarkers);
                map.fitBounds(group.getBounds().pad(0.1));
            }
            
            Swal.fire('Selesai', 'Ditemukan ' + response.kos.length + ' kos', 'success');
        },
        error: function(xhr) {
            Swal.close();
            Swal.fire('Error', 'Gagal mencari kos. Silakan coba lagi.', 'error');
        }
    });
});

// ============================================
// TAMPILKAN RUTE (DARI LIST ATAU POPUP)
// ============================================
$(document).on('click', '.show-route, .route-btn-popup', function() {
    var lat = $(this).data('lat');
    var lng = $(this).data('lng');
    var name = $(this).data('name');
    showRoute(lat, lng, name);
});

function showRoute(destLat, destLng, destName) {
    // Hapus routing lama
    if (routingControl) {
        map.removeControl(routingControl);
    }
    
    // Tambah routing baru
    routingControl = L.Routing.control({
        waypoints: [
            L.latLng(selectedKampusLat, selectedKampusLng),
            L.latLng(destLat, destLng)
        ],
        routeWhileDragging: false,
        showAlternatives: false,
        lineOptions: {
            styles: [{color: '#2196f3', opacity: 0.8, weight: 6}]
        },
        createMarker: function() { return null; }, // Jangan buat marker baru
        router: L.Routing.osrmv1({
            serviceUrl: 'https://router.project-osrm.org/route/v1',
            profile: 'foot' // 'foot' untuk jalan kaki, 'driving' untuk mobil
        }),
        plan: L.Routing.plan([
            L.latLng(selectedKampusLat, selectedKampusLng),
            L.latLng(destLat, destLng)
        ], {
            createMarker: function() { return null; }
        })
    }).addTo(map);
    
    routingControl.on('routesfound', function(e) {
        var routes = e.routes;
        var summary = routes[0].summary;
        var distance = (summary.totalDistance / 1000).toFixed(2);
        var time = Math.round(summary.totalTime / 60);
        
        Swal.fire({
            title: 'Rute ke ' + destName,
            html: '<p>📏 Jarak: <b>' + distance + ' km</b></p><p>⏱ Estimasi: <b>' + time + ' menit</b> (jalan kaki)</p>',
            icon: 'info'
        });
    });
}

// ============================================
// RESET PETA
// ============================================
$('#resetBtn').click(function() {
    // Hapus routing
    if (routingControl) {
        map.removeControl(routingControl);
        routingControl = null;
    }
    
    // Hapus circle
    if (radiusCircle) {
        map.removeLayer(radiusCircle);
    }
    
    // Hapus marker kos
    markers.forEach(m => map.removeLayer(m));
    markers = [];
    
    // Reset ke tampilan awal
    initMap(selectedKampusLat, selectedKampusLng, 15);
    $('#hasilPencarian').html('<div class="p-4 text-center text-muted"><i class="fas fa-map-marked-alt fa-3x mb-3"></i><p>Gunakan filter dan klik <strong>Cari Kos Terdekat</strong></p></div>');
    $('#resultCount').text('');
});

// ============================================
// INIT
// ============================================
$(document).ready(function() {
    initMap(selectedKampusLat, selectedKampusLng, 13);
});
</script>
@endpush