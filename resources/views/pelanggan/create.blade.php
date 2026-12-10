@extends('layouts.app')

@section('title', 'Tambah Pelanggan - Laundry Berkah')
@section('breadcrumb', 'Pelanggan / Tambah')
@section('heading', 'Tambah Pelanggan')
@section('subtitle', 'Masukkan informasi pelanggan baru.')

@section('content')

<div class="panel">
    <div class="panel-heading">
        <div>
            <h2>Form Pelanggan Baru</h2>
            <p>Pastikan informasi pelanggan sudah benar.</p>
        </div>
    </div>

    <form action="{{ route('pelanggan.store') }}" method="POST">
        @csrf

        @include('pelanggan.partials.form')

        <div style="display:flex;gap:10px;margin-top:25px">
            <button type="submit" class="btn">Simpan Pelanggan</button>
            <a href="{{ route('pelanggan.index') }}" class="btn btn-light">Kembali</a>
        </div>
    </form>
</div>

@endsection
