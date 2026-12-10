@extends('layouts.app')

@section('title', 'Data Transaksi - Laundry Berkah')
@section('breadcrumb', 'Transaksi')
@section('heading', 'Data Transaksi')
@section('subtitle', 'Kelola seluruh transaksi Laundry Berkah.')

@section('content')

<div class="panel">

    <div class="panel-heading">
        <div>
            <h2>Daftar Transaksi</h2>
            <p>Informasi seluruh transaksi pelanggan.</p>
        </div>

        <a href="{{ route('transaksi.create') }}" class="btn">
            + Tambah Transaksi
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
                    <th>TANGGAL MASUK</th>
                    <th>TANGGAL SELESAI</th>
                    <th>TOTAL HARGA</th>
                    <th>STATUS</th>
                    <th>AKSI</th>
                </tr>
            </thead>

            <tbody>
                @forelse($transaksis as $index => $transaksi)
                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td>{{ $transaksi->kode_transaksi }}</td>

                        <td>
                            {{ $transaksi->pelanggan->nama_pelanggan ?? '-' }}
                        </td>

                        <td>
                            {{ $transaksi->tanggal_masuk }}
                        </td>

                        <td>
                            {{ $transaksi->tanggal_selesai ?? '-' }}
                        </td>

                        <td>
                            Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}
                        </td>

                        <td>{{ ucfirst($transaksi->status) }}</td>

                        <td>
                            <div class="actions">
                                <a href="{{ route('transaksi.show', $transaksi->id) }}"
                                   class="btn btn-light btn-small">
                                    Detail
                                </a>

                                <a href="{{ route('transaksi.edit', $transaksi->id) }}"
                                   class="btn btn-small">
                                    Edit
                                </a>

                                <form action="{{ route('transaksi.destroy', $transaksi->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-small">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align:center;padding:35px;">
                            Belum ada data transaksi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
