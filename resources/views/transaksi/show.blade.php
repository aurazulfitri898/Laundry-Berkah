@extends('layouts.app')

@section('title', 'Detail Transaksi - Laundry Berkah')
@section('breadcrumb', 'Transaksi / Detail')
@section('heading', 'Detail Transaksi')
@section('subtitle', 'Informasi lengkap transaksi pelanggan.')

@section('content')

<div class="panel">

    <div class="panel-heading">
        <div>
            <h2>Informasi Transaksi</h2>
            <p>Detail transaksi Laundry Berkah.</p>
        </div>

        <a href="{{ route('transaksi.index') }}" class="btn btn-light">
            Kembali
        </a>
    </div>

    <div class="form-group">
        <label>Kode Transaksi</label>
        <p>{{ $transaksi->kode_transaksi }}</p>
    </div>

    <div class="form-group">
        <label>Nama Pelanggan</label>
        <p>{{ $transaksi->pelanggan->nama_pelanggan ?? '-' }}</p>
    </div>

    <div class="form-group">
        <label>Nomor HP</label>
        <p>{{ $transaksi->pelanggan->no_hp ?? '-' }}</p>
    </div>

    <div class="form-group">
        <label>Tanggal Masuk</label>
        <p>{{ $transaksi->tanggal_masuk }}</p>
    </div>

    <div class="form-group">
        <label>Tanggal Selesai</label>
        <p>{{ $transaksi->tanggal_selesai ?? '-' }}</p>
    </div>

    <div class="form-group">
        <label>Status Transaksi</label>
        <p>{{ ucfirst($transaksi->status) }}</p>
    </div>

    <div class="form-group">
        <label>Total Harga</label>
        <p>
            Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}
        </p>
    </div>

    <div class="form-group">
        <label>Catatan</label>
        <p>{{ $transaksi->catatan ?? '-' }}</p>
    </div>

    <div class="form-group">
        <label>Tanggal Dibuat</label>
        <p>
            {{ $transaksi->created_at
                ? $transaksi->created_at->format('d/m/Y H:i')
                : '-' }}
        </p>
    </div>

    <div style="margin-top:20px;">
        <a href="{{ route('transaksi.edit', $transaksi->id) }}"
           class="btn">
            Edit Transaksi
        </a>
    </div>

</div>

@endsection
