@extends('layouts.app')

@section('title', 'Detail Pelanggan - Laundry Berkah')
@section('breadcrumb', 'Pelanggan / Detail')
@section('heading', 'Detail Pelanggan')
@section('subtitle', 'Informasi lengkap pelanggan.')

@section('content')

<div class="panel">
    <div class="panel-heading">
        <div>
            <h2>{{ $pelanggan->nama_pelanggan }}</h2>
            <p>Informasi pelanggan Laundry Berkah.</p>
        </div>

        <a href="{{ route('pelanggan.edit', $pelanggan->id) }}" class="btn">
            Edit Data
        </a>
    </div>

    <div style="display:grid;gap:20px;max-width:600px">
        <div>
            <label>Nama Lengkap</label>
            <p>{{ $pelanggan->nama_pelanggan }}</p>
        </div>

        <div>
            <label>Nomor HP</label>
            <p>{{ $pelanggan->no_hp }}</p>
        </div>

        <div>
            <label>Alamat</label>
            <p>{{ $pelanggan->alamat ?: 'Belum diisi' }}</p>
        </div>

        <div>
            <label>Tanggal Terdaftar</label>
            <p>{{ $pelanggan->created_at->format('d F Y, H:i') }}</p>
        </div>
    </div>

    <div style="margin-top:30px">
        <a href="{{ route('pelanggan.index') }}" class="btn btn-light">
            Kembali ke Daftar
        </a>
    </div>
</div>

@endsection
