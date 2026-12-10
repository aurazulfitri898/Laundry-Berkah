@extends('layouts.app')

@section('title', 'Data Layanan - Laundry Berkah')
@section('breadcrumb', 'Layanan')
@section('heading', 'Data Layanan')
@section('subtitle', 'Kelola jenis layanan dan harga Laundry Berkah.')

@section('content')

<div class="content-card">

    <div class="content-header">
        <div>
            <h3>Daftar Layanan</h3>
            <p>Informasi layanan yang tersedia di Laundry Berkah.</p>
        </div>

        <a href="{{ route('layanan.create') }}" class="btn-primary">
            + Tambah Layanan
        </a>
    </div>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Layanan</th>
                    <th>Jenis</th>
                    <th>Harga</th>
                    <th>Satuan</th>
                    <th>Estimasi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($layanans as $layanan)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $layanan->nama_layanan }}</td>
                        <td>{{ ucfirst($layanan->jenis_layanan) }}</td>
                        <td>Rp{{ number_format($layanan->harga, 0, ',', '.') }}</td>
                        <td>{{ $layanan->satuan }}</td>
                        <td>{{ $layanan->estimasi_hari }} hari</td>
                        <td>
                            @if($layanan->aktif)
                                <span class="status-active">Aktif</span>
                            @else
                                <span class="status-inactive">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('layanan.edit', $layanan->id) }}"
                               class="btn-edit">Edit</a>

                            <form action="{{ route('layanan.destroy', $layanan->id) }}"
                                  method="POST"
                                  style="display:inline;"
                                  onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="empty-data">
                            Belum ada data layanan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
