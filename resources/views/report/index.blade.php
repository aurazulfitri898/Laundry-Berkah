@extends('layouts.app')

@section('title', 'Laporan - Laundry Berkah')
@section('breadcrumb', 'Laporan')
@section('heading', 'Laporan Laundry')
@section('subtitle', 'Ringkasan transaksi dan pendapatan Laundry Berkah.')

@section('content')

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <h5 class="mb-3">Filter Periode Laporan</h5>

        <form action="{{ route('laporan.index') }}" method="GET">
            <div class="row align-items-end">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Tanggal Mulai</label>
                    <input type="date"
                        name="tanggal_mulai"
                        class="form-control"
                        value="{{ request('tanggal_mulai') }}">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Tanggal Selesai</label>
                    <input type="date"
                        name="tanggal_selesai"
                        class="form-control"
                        value="{{ request('tanggal_selesai') }}">
                </div>

                <div class="col-md-4 mb-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        Filter
                    </button>

                    <a href="{{ route('laporan.index') }}"
                        class="btn btn-light border">
                        Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <p class="text-muted mb-1">Total Transaksi</p>
                <h3 class="fw-bold">{{ $totalTransaksi }}</h3>
                <small class="text-muted">Seluruh transaksi pada periode</small>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <p class="text-muted mb-1">Total Nilai Transaksi</p>
                <h3 class="fw-bold text-primary">
                    Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                </h3>
                <small class="text-muted">Tidak termasuk transaksi dibatalkan</small>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <p class="text-muted mb-1">Total Pembayaran Tercatat</p>
                <h3 class="fw-bold text-success">
                    Rp {{ number_format($totalPembayaran, 0, ',', '.') }}
                </h3>
                <small class="text-muted">Jumlah pembayaran yang tersimpan</small>
            </div>
        </div>
    </div>

</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <h5 class="mb-3">Ringkasan Status Transaksi</h5>

        <div class="row g-3">
            <div class="col-md-4">
                <div class="p-3 bg-light rounded">
                    <span class="text-muted">Menunggu</span>
                    <h4 class="mb-0">{{ $jumlahMenunggu }}</h4>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-3 bg-light rounded">
                    <span class="text-muted">Diproses</span>
                    <h4 class="mb-0">{{ $jumlahDiproses }}</h4>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-3 bg-light rounded">
                    <span class="text-muted">Selesai</span>
                    <h4 class="mb-0">{{ $jumlahSelesai }}</h4>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-3 bg-light rounded">
                    <span class="text-muted">Diambil</span>
                    <h4 class="mb-0">{{ $jumlahDiambil }}</h4>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-3 bg-light rounded">
                    <span class="text-muted">Dibatalkan</span>
                    <h4 class="mb-0">{{ $jumlahDibatalkan }}</h4>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <h5 class="mb-3">Daftar Transaksi</h5>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Kode Transaksi</th>
                        <th>Pelanggan</th>
                        <th>Tanggal Masuk</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($transaksis as $transaksi)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td class="fw-semibold">
                                {{ $transaksi->kode_transaksi }}
                            </td>

                            <td>
                                {{ $transaksi->pelanggan->nama_pelanggan ?? '-' }}
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($transaksi->tanggal_masuk)->format('d-m-Y') }}
                            </td>

                            <td>
                                Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}
                            </td>

                            <td>
                                @php
                                    $warna = [
                                        'menunggu' => 'warning',
                                        'diproses' => 'primary',
                                        'selesai' => 'success',
                                        'diambil' => 'info',
                                        'dibatalkan' => 'danger',
                                    ];
                                @endphp

                                <span class="badge bg-{{ $warna[$transaksi->status] ?? 'secondary' }}">
                                    {{ ucfirst($transaksi->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Belum ada data transaksi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

@endsection
