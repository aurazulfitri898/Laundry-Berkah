@extends('layouts.app')

@section('title', 'Data Pelanggan - Laundry Berkah')
@section('breadcrumb', 'Pelanggan')
@section('heading', 'Data Pelanggan')
@section('subtitle', 'Kelola informasi pelanggan Laundry Berkah.')

@section('content')

<div class="panel">

    {{-- HEADER HALAMAN --}}
    <div class="panel-heading">
        <div>
            <h2>Daftar Pelanggan</h2>
            <p>Informasi seluruh pelanggan yang terdaftar di Laundry Berkah.</p>
        </div>

        <a href="{{ route('pelanggan.create') }}" class="btn">
            + Tambah Pelanggan
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    {{-- PENCARIAN --}}
    <form action="{{ route('pelanggan.index') }}"
          method="GET"
          class="search">

        <input
            type="text"
            name="search"
            placeholder="Cari nama atau nomor HP pelanggan..."
            value="{{ request('search') }}"
        >

        <button type="submit" class="btn">
            Cari
        </button>

        @if(request()->filled('search'))
            <a href="{{ route('pelanggan.index') }}"
               class="btn btn-light">
                Reset
            </a>
        @endif

    </form>

    {{-- INFORMASI JUMLAH --}}
    <div style="margin-bottom:15px;font-size:12px;color:#849197">
        Menampilkan
        <strong>{{ $pelanggans->count() }}</strong>
        dari
        <strong>{{ $pelanggans->total() }}</strong>
        data pelanggan.
    </div>

    {{-- TABEL PELANGGAN --}}
    <div class="table-wrap">

        <table>
            <thead>
                <tr>
                    <th>NO</th>
                    <th>NAMA PELANGGAN</th>
                    <th>NOMOR HP</th>
                    <th>ALAMAT</th>
                    <th>TANGGAL DAFTAR</th>
                    <th>AKSI</th>
                </tr>
            </thead>

            <tbody>

                @forelse($pelanggans as $index => $pelanggan)

                    <tr>
                        <td>
                            {{ $pelanggans->firstItem() + $index }}
                        </td>

                        <td class="customer-name">
                            {{ $pelanggan->nama_pelanggan }}
                        </td>

                        <td>
                            {{ $pelanggan->no_hp }}
                        </td>

                        <td>
                            {{ $pelanggan->alamat ?: '-' }}
                        </td>

                        <td>
                            {{ $pelanggan->created_at
                                ? $pelanggan->created_at->format('d/m/Y')
                                : '-' }}
                        </td>

                        <td>
                            <div class="actions">

                                {{-- DETAIL --}}
                                <a href="{{ route('pelanggan.show', $pelanggan->id) }}"
                                   class="btn btn-light btn-small">
                                    Detail
                                </a>

                                {{-- EDIT --}}
                                <a href="{{ route('pelanggan.edit', $pelanggan->id) }}"
                                   class="btn btn-small">
                                    Edit
                                </a>

                                {{-- HAPUS --}}
                                <form
                                    action="{{ route('pelanggan.destroy', $pelanggan->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus pelanggan ini?')">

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
                        <td colspan="6"
                            style="text-align:center;padding:40px;color:#849197">

                            @if(request()->filled('search'))
                                Pelanggan yang kamu cari tidak ditemukan.
                            @else
                                Belum ada data pelanggan.
                                Silakan tambahkan pelanggan baru.
                            @endif

                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>

    </div>

    {{-- PAGINATION --}}
    @if($pelanggans->hasPages())
        <div class="pagination">
            {{ $pelanggans->links() }}
        </div>
    @endif

</div>

@endsection
