@if ($errors->any())
    <div class="error">
        <ul>
            @foreach ($errors->all() as $pesan)
                <li>{{ $pesan }}</li>
            @endforeach
        </ul>
    </div>
@endif

<label>Nama makanan</label>
<input type="text" name="nama_makanan" value="{{ old('nama_makanan', $makanan->nama_makanan ?? '') }}">

<label>Nama tempat makan</label>
<input type="text" name="nama_tempat" value="{{ old('nama_tempat', $makanan->nama_tempat ?? '') }}">

<label>Jumlah porsi</label>
<input type="number" name="jumlah" value="{{ old('jumlah', $makanan->jumlah ?? '') }}">

<label>Harga (isi 0 kalau gratis)</label>
<input type="number" name="harga" value="{{ old('harga', $makanan->harga ?? 0) }}">

<label>Batas waktu ambil</label>
<input type="datetime-local" name="batas_waktu"
       value="{{ old('batas_waktu', isset($makanan) ? $makanan->batas_waktu->format('Y-m-d\TH:i') : '') }}">

<label>Status</label>
<select name="status">
    <option value="tersedia" {{ old('status', $makanan->status ?? 'tersedia') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
    <option value="habis" {{ old('status', $makanan->status ?? '') == 'habis' ? 'selected' : '' }}>Habis</option>
</select>

<label>Link Google Maps (opsional)</label>
<input type="url" name="link_maps" value="{{ old('link_maps', $makanan->link_maps ?? '') }}" placeholder="https://maps.google.com/...">

<label>Nomor WhatsApp (opsional)</label>
<input type="text" name="nomor_wa" value="{{ old('nomor_wa', $makanan->nomor_wa ?? '') }}" placeholder="08xxxxxxxxxx">
<label>Pilih Lokasi di Peta (klik peta untuk menandai tempat)</label>
<div id="peta" style="height: 300px; width: 100%; max-width: 600px; border-radius: 10px; margin-top: 6px;"></div>

<input type="hidden" name="latitude" id="latitude" value="{{ old('latitude', $makanan->latitude ?? '') }}">
<input type="hidden" name="longitude" id="longitude" value="{{ old('longitude', $makanan->longitude ?? '') }}">

<p id="info-koordinat" class="waktu" style="margin-top: 4px;">
    @if (isset($makanan) && $makanan->latitude)
        Lokasi tersimpan: {{ $makanan->latitude }}, {{ $makanan->longitude }}
    @else
        Belum ada titik lokasi.
    @endif
</p>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    (function () {
        // Default di sekitar kampus UMS (bisa disesuaikan)
        var defaultLat = {{ old('latitude', $makanan->latitude ?? -7.5376) }};
        var defaultLng = {{ old('longitude', $makanan->longitude ?? 110.7586) }};

        var map = L.map('peta').setView([defaultLat, defaultLng], 15);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        var marker = null;

        if (document.getElementById('latitude').value && document.getElementById('longitude').value) {
            marker = L.marker([defaultLat, defaultLng]).addTo(map);
        }

        map.on('click', function (e) {
            var lat = e.latlng.lat.toFixed(7);
            var lng = e.latlng.lng.toFixed(7);

            document.getElementById('latitude').value = lat;
            document.getElementById('longitude').value = lng;
            document.getElementById('info-koordinat').textContent = 'Lokasi dipilih: ' + lat + ', ' + lng;

            if (marker) {
                marker.setLatLng(e.latlng);
            } else {
                marker = L.marker(e.latlng).addTo(map);
            }
        });
    })();
</script>
<label>Foto makanan (jpg atau png, maksimal 2 MB)</label>
<input type="file" name="foto">

@if (isset($makanan) && $makanan->foto)
    <p>Foto saat ini:</p>
    <img src="{{ asset('uploads/' . $makanan->foto) }}" width="150">
@endif

<button type="submit">Simpan</button>
<a href="/makanan">Batal</a>