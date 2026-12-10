@extends('layouts.app')

@section('title', 'Edit Pembayaran - Laundry Berkah')
@section('breadcrumb', 'Pembayaran / Edit')
@section('heading', 'Edit Pembayaran')
@section('subtitle', 'Perbarui informasi pembayaran pelanggan.')

@section('content')

<div class="panel">

    <div class="panel-heading">
        <div>
            <h2>Form Edit Pembayaran</h2>
            <p>Perbarui data pembayaran berikut.</p>
        </div>

        <a href="{{ route('pembayaran.index') }}" class="btn btn-light">
            Kembali
        </a>
    </div>

    <form action="{{ route('pembayaran.update', $pembayaran->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Transaksi</label>

            <select name="transaksi_id" required>
                @foreach($transaksis as $transaksi)
                    <option value="{{ $transaksi->id }}"
                        {{ old('transaksi_id', $pembayaran->transaksi_id) == $transaksi->id ? 'selected' : '' }}>

                        {{ $transaksi->kode_transaksi }}
                        - {{ $transaksi->pelanggan->nama_pelanggan ?? '-' }}

                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Jumlah Bayar (Rp)</label>

            <input type="number"
                   name="jumlah_bayar"
                   value="{{ old('jumlah_bayar', $pembayaran->jumlah_bayar) }}"
                   min="1"
                   required>
        </div>

        <div class="form-group">
            <label>Metode Pembayaran</label>

            <select name="metode_pembayaran" required>
                @foreach(['tunai', 'transfer', 'qris'] as $metode)
                    <option value="{{ $metode }}"
                        {{ old('metode_pembayaran', $pembayaran->metode_pembayaran) == $metode ? 'selected' : '' }}>
                        {{ strtoupper($metode) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Status Pembayaran</label>

            <select name="status_pembayaran" required>
                @foreach(['belum_bayar', 'dp', 'lunas'] as $status)
                    <option value="{{ $status }}"
                        {{ old('status_pembayaran', $pembayaran->status_pembayaran) == $status ? 'selected' : '' }}>
                        {{ ucfirst(str_replace('_', ' ', $status)) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Tanggal Bayar</label>

            <input type="date"
                   name="tanggal_bayar"
                   value="{{ old('tanggal_bayar', $pembayaran->tanggal_bayar) }}">
        </div>

        <div class="form-group">
            <label>Keterangan</label>

            <textarea name="keterangan"
                      rows="4">{{ old('keterangan', $pembayaran->keterangan) }}</textarea>
        </div>

        <button type="submit" class="btn">
            Simpan Perubahan
        </button>

    </form>

</div>

@endsection
