@extends('layouts.app')

@section('title', 'Tambah Pembayaran - Laundry Berkah')
@section('breadcrumb', 'Pembayaran / Tambah')
@section('heading', 'Tambah Pembayaran')
@section('subtitle', 'Catat pembayaran transaksi pelanggan.')

@section('content')

<div class="panel">

    <div class="panel-heading">
        <div>
            <h2>Form Tambah Pembayaran</h2>
            <p>Lengkapi informasi pembayaran berikut.</p>
        </div>

        <a href="{{ route('pembayaran.index') }}" class="btn btn-light">
            Kembali
        </a>
    </div>

    <form action="{{ route('pembayaran.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Transaksi</label>

            <select name="transaksi_id" required>
                <option value="">-- Pilih Transaksi --</option>

                @foreach($transaksis as $transaksi)
                    <option value="{{ $transaksi->id }}"
                        {{ old('transaksi_id') == $transaksi->id ? 'selected' : '' }}>

                        {{ $transaksi->kode_transaksi }}
                        - {{ $transaksi->pelanggan->nama_pelanggan ?? '-' }}
                        (Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }})

                    </option>
                @endforeach
            </select>

            @error('transaksi_id')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label>Jumlah Bayar (Rp)</label>

            <input type="number"
                   name="jumlah_bayar"
                   value="{{ old('jumlah_bayar') }}"
                   min="1"
                   placeholder="Masukkan jumlah pembayaran"
                   required>

            @error('jumlah_bayar')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label>Metode Pembayaran</label>

            <select name="metode_pembayaran" required>
                <option value="">-- Pilih Metode --</option>
                <option value="tunai">Tunai</option>
                <option value="transfer">Transfer</option>
                <option value="qris">QRIS</option>
            </select>

            @error('metode_pembayaran')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label>Status Pembayaran</label>

            <select name="status_pembayaran" required>
                <option value="">-- Pilih Status --</option>
                <option value="belum_bayar">Belum Bayar</option>
                <option value="dp">DP</option>
                <option value="lunas">Lunas</option>
            </select>

            @error('status_pembayaran')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label>Tanggal Bayar</label>

            <input type="date"
                   name="tanggal_bayar"
                   value="{{ old('tanggal_bayar') }}">

            @error('tanggal_bayar')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label>Keterangan</label>

            <textarea name="keterangan"
                      rows="4"
                      placeholder="Masukkan keterangan pembayaran">{{ old('keterangan') }}</textarea>

            @error('keterangan')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" class="btn">
            Simpan Pembayaran
        </button>

    </form>

</div>

@endsection
