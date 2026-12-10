@extends('layouts.app')

@section('title', 'Tambah Layanan - Laundry Berkah')
@section('breadcrumb', 'Layanan / Tambah')
@section('heading', 'Tambah Layanan')
@section('subtitle', 'Tambahkan jenis layanan baru Laundry Berkah.')

@section('content')

<div class="panel">

    <div class="panel-heading">
        <div>
            <h2>Form Tambah Layanan</h2>
            <p>Lengkapi informasi layanan laundry berikut.</p>
        </div>

        <a href="{{ route('layanan.index') }}" class="btn btn-light">
            Kembali
        </a>
    </div>

    <form action="{{ route('layanan.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Nama Layanan</label>
            <input
                type="text"
                name="nama_layanan"
                value="{{ old('nama_layanan') }}"
                placeholder="Contoh: Cuci Kering"
                required
            >
            @error('nama_layanan')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label>Jenis Layanan</label>
            <select name="jenis_layanan" required>
                <option value="">-- Pilih Jenis Layanan --</option>
                <option value="kiloan" {{ old('jenis_layanan') == 'kiloan' ? 'selected' : '' }}>
                    Kiloan
                </option>
                <option value="satuan" {{ old('jenis_layanan') == 'satuan' ? 'selected' : '' }}>
                    Satuan
                </option>
            </select>
            @error('jenis_layanan')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label>Harga (Rp)</label>
            <input
                type="number"
                name="harga"
                value="{{ old('harga') }}"
                min="0"
                step="0.01"
                placeholder="Contoh: 7000"
                required
            >
            @error('harga')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label>Satuan</label>
            <input
                type="text"
                name="satuan"
                value="{{ old('satuan') }}"
                placeholder="Contoh: kg, pcs, pasang"
                required
            >
            @error('satuan')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label>Estimasi Pengerjaan (Hari)</label>
            <input
                type="number"
                name="estimasi_hari"
                value="{{ old('estimasi_hari', 2) }}"
                min="1"
                required
            >
            @error('estimasi_hari')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label>Status Layanan</label>
            <select name="aktif" required>
                <option value="1" {{ old('aktif', '1') == '1' ? 'selected' : '' }}>
                    Aktif
                </option>
                <option value="0" {{ old('aktif') === '0' ? 'selected' : '' }}>
                    Tidak Aktif
                </option>
            </select>
            @error('aktif')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" class="btn">
            Simpan Layanan
        </button>

    </form>

</div>

@endsection
