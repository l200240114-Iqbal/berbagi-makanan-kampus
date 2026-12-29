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

<label>Foto makanan (jpg atau png, maksimal 2 MB)</label>
<input type="file" name="foto">

@if (isset($makanan) && $makanan->foto)
    <p>Foto saat ini:</p>
    <img src="{{ asset('uploads/' . $makanan->foto) }}" width="150">
@endif

<button type="submit">Simpan</button>
<a href="/makanan">Batal</a>