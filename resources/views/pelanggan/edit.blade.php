@extends('layouts.app')

@section('title', 'Edit Pelanggan - Laundry Berkah')
@section('breadcrumb', 'Pelanggan / Edit')
@section('heading', 'Edit Pelanggan')
@section('subtitle', 'Perbarui informasi pelanggan.')

@section('content')

<div class="panel">
    <div class="panel-heading">
        <div>
            <h2>Form Edit Pelanggan</h2>
            <p>Ubah informasi pelanggan yang diperlukan.</p>
        </div>
    </div>

    <form action="{{ route('pelanggan.update', $pelanggan->id) }}" method="POST">
        @csrf
        @method('PUT')

        @include('pelanggan.partials.form')

        <div style="display:flex;gap:10px;margin-top:25px">
            <button type="submit" class="btn">Simpan Perubahan</button>
            <a href="{{ route('pelanggan.index') }}" class="btn btn-light">Kembali</a>
        </div>
    </form>
</div>

@endsection
