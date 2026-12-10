<div class="form-group">
    <label for="nama_pelanggan">Nama Lengkap</label>
    <input
        type="text"
        id="nama_pelanggan"
        name="nama_pelanggan"
        value="{{ old('nama_pelanggan', $pelanggan->nama_pelanggan ?? '') }}"
        placeholder="Masukkan nama pelanggan"
        required
    >
    @error('nama_pelanggan')
        <div class="error-text">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="no_hp">Nomor HP</label>
    <input
        type="text"
        id="no_hp"
        name="no_hp"
        value="{{ old('no_hp', $pelanggan->no_hp ?? '') }}"
        placeholder="Contoh: 081234567890"
        maxlength="20"
        required
    >
    @error('no_hp')
        <div class="error-text">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="alamat">Alamat</label>
    <textarea
        id="alamat"
        name="alamat"
        placeholder="Masukkan alamat pelanggan"
    >{{ old('alamat', $pelanggan->alamat ?? '') }}</textarea>
    @error('alamat')
        <div class="error-text">{{ $message }}</div>
    @enderror
</div>
