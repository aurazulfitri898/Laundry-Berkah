@extends('layouts.app')

@section('title', 'Detail Pembayaran - Laundry Berkah')
@section('breadcrumb', 'Pembayaran / Detail')
@section('heading', 'Detail Pembayaran')
@section('subtitle', 'Informasi lengkap pembayaran pelanggan.')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="mb-0">Informasi Pembayaran</h5>
            <span class="badge bg-success">
                {{ ucfirst(str_replace('_', ' ', $pembayaran->status_pembayaran)) }}
            </span>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="text-muted">Kode Transaksi</label>
                <div class="fw-semibold">
                    {{ $pembayaran->transaksi->kode_transaksi ?? '-' }}
                </div>
            </div>

            <div class="col-md-6 mb-3">
                <label class="text-muted">Nama Pelanggan</label>
                <div class="fw-semibold">
                    {{ $pembayaran->transaksi->pelanggan->nama_pelanggan ?? '-' }}
                </div>
            </div>

            <div class="col-md-6 mb-3">
                <label class="text-muted">Jumlah Bayar</label>
                <div class="fw-semibold text-success">
                    Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                </div>
            </div>

            <div class="col-md-6 mb-3">
                <label class="text-muted">Metode Pembayaran</label>
                <div class="fw-semibold">
                    {{ ucfirst($pembayaran->metode_pembayaran) }}
                </div>
            </div>

            <div class="col-md-6 mb-3">
                <label class="text-muted">Tanggal Bayar</label>
                <div class="fw-semibold">
                    {{ $pembayaran->tanggal_bayar
                        ? \Carbon\Carbon::parse($pembayaran->tanggal_bayar)->format('d-m-Y')
                        : '-' }}
                </div>
            </div>

            <div class="col-md-6 mb-3">
                <label class="text-muted">Keterangan</label>
                <div class="fw-semibold">
                    {{ $pembayaran->keterangan ?? '-' }}
                </div>
            </div>
        </div>

        <hr>

        <div class="d-flex justify-content-end">
            <a href="{{ route('pembayaran.index') }}"
                class="btn btn-secondary">
                Kembali
            </a>
        </div>

    </div>
</div>

@endsection
