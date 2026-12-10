@extends('layouts.app')

@section('title', 'Edit Transaksi - Laundry Berkah')
@section('breadcrumb', 'Transaksi / Edit')
@section('heading', 'Edit Transaksi')
@section('subtitle', 'Perbarui informasi transaksi pelanggan.')

@section('content')

<div class="panel">

    <div class="panel-heading">
        <div>
            <h2>Form Edit Transaksi</h2>
            <p>Perbarui data transaksi berikut.</p>
        </div>

        <a href="{{ route('transaksi.index') }}" class="btn btn-light">
            Kembali
        </a>
    </div>

    <form action="{{ route('transaksi.update', $transaksi->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nama Pelanggan</label>

            <select name="pelanggan_id" required>
                @foreach($pelanggans as $pelanggan)
                    <option value="{{ $pelanggan->id }}"
                        {{ old('pelanggan_id', $transaksi->pelanggan_id) == $pelanggan->id ? 'selected' : '' }}>
                        {{ $pelanggan->nama_pelanggan }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Tanggal Masuk</label>

            <input type="date"
                   name="tanggal_masuk"
                   value="{{ old('tanggal_masuk', $transaksi->tanggal_masuk) }}"
                   required>
        </div>

        <div class="form-group">
            <label>Tanggal Selesai</label>

            <input type="date"
                   name="tanggal_selesai"
                   value="{{ old('tanggal_selesai', $transaksi->tanggal_selesai) }}">
        </div>

        <div class="form-group">
            <label>Status Transaksi</label>

            <select name="status" required>
                @foreach(['menunggu', 'diproses', 'selesai', 'diambil', 'dibatalkan'] as $status)
                    <option value="{{ $status }}"
                        {{ old('status', $transaksi->status) == $status ? 'selected' : '' }}>
                        {{ ucfirst($status) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Catatan</label>

            <textarea name="catatan" rows="4">{{ old('catatan', $transaksi->catatan) }}</textarea>
        </div>

        <button type="submit" class="btn">
            Simpan Perubahan
        </button>

    </form>

</div>

@endsection
