@extends('layouts.app')

@section('title', 'Data Pembayaran - Laundry Berkah')
@section('breadcrumb', 'Pembayaran')
@section('heading', 'Data Pembayaran')
@section('subtitle', 'Kelola pembayaran transaksi Laundry Berkah.')

@section('content')

<div class="panel">

    <div class="panel-heading">
        <div>
            <h2>Daftar Pembayaran</h2>
            <p>Informasi pembayaran seluruh pelanggan.</p>
        </div>

        <a href="{{ route('pembayaran.create') }}" class="btn">
            + Tambah Pembayaran
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>NO</th>
                    <th>KODE TRANSAKSI</th>
                    <th>PELANGGAN</th>
                    <th>JUMLAH BAYAR</th>
                    <th>METODE</th>
                    <th>STATUS</th>
                    <th>TANGGAL BAYAR</th>
                    <th>AKSI</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pembayarans as $index => $pembayaran)
                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td>
                            {{ $pembayaran->transaksi->kode_transaksi ?? '-' }}
                        </td>

                        <td>
                            {{ $pembayaran->transaksi->pelanggan->nama_pelanggan ?? '-' }}
                        </td>

                        <td>
                            Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                        </td>

                        <td>{{ strtoupper($pembayaran->metode_pembayaran) }}</td>

                        <td>{{ ucfirst(str_replace('_', ' ', $pembayaran->status_pembayaran)) }}</td>

                        <td>{{ $pembayaran->tanggal_bayar ?? '-' }}</td>

                        <td>
                            <div class="actions">

                                <a href="{{ route('pembayaran.show', $pembayaran->id) }}"
                                   class="btn btn-light btn-small">
                                    Detail
                                </a>

                                <a href="{{ route('pembayaran.edit', $pembayaran->id) }}"
                                   class="btn btn-small">
                                    Edit
                                </a>

                                <form action="{{ route('pembayaran.destroy', $pembayaran->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus pembayaran ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-small">
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align:center;padding:35px;">
                            Belum ada data pembayaran.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
