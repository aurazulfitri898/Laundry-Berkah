@extends('layouts.app')

@section('title', 'Tambah Transaksi - Laundry Berkah')
@section('breadcrumb', 'Transaksi / Tambah')
@section('heading', 'Tambah Transaksi')
@section('subtitle', 'Catat pesanan laundry dan hitung total biaya otomatis.')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Periksa kembali data berikut:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('transaksi.store') }}" method="POST">
            @csrf

            <h5 class="mb-3">Informasi Transaksi</h5>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Pelanggan</label>
                    <select name="pelanggan_id" class="form-select" required>
                        <option value="">-- Pilih Pelanggan --</option>
                        @foreach ($pelanggans as $pelanggan)
                            <option value="{{ $pelanggan->id }}"
                                {{ old('pelanggan_id') == $pelanggan->id ? 'selected' : '' }}>
                                {{ $pelanggan->nama_pelanggan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        @foreach ([
                            'menunggu' => 'Menunggu',
                            'diproses' => 'Diproses',
                            'selesai' => 'Selesai',
                            'diambil' => 'Diambil',
                            'dibatalkan' => 'Dibatalkan'
                        ] as $value => $label)
                            <option value="{{ $value }}"
                                {{ old('status', 'menunggu') == $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Masuk</label>
                    <input type="date"
                        name="tanggal_masuk"
                        class="form-control"
                        value="{{ old('tanggal_masuk', date('Y-m-d')) }}"
                        required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Selesai</label>
                    <input type="date"
                        name="tanggal_selesai"
                        class="form-control"
                        value="{{ old('tanggal_selesai') }}">
                </div>

                <div class="col-12 mb-4">
                    <label class="form-label">Catatan</label>
                    <textarea name="catatan"
                        class="form-control"
                        rows="2"
                        placeholder="Catatan tambahan (opsional)">{{ old('catatan') }}</textarea>
                </div>
            </div>

            <hr>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Layanan Laundry</h5>
                <button type="button" class="btn btn-sm btn-primary" id="tambahLayanan">
                    + Tambah Layanan
                </button>
            </div>

            <div id="daftarLayanan">
                @php
                    $oldLayanan = old('layanan_id', ['']);
                    $oldJumlah = old('jumlah', ['']);
                @endphp

                @foreach ($oldLayanan as $i => $oldId)
                    <div class="row align-items-end layanan-item mb-3">
                        <div class="col-md-5">
                            <label class="form-label">Pilih Layanan</label>
                            <select name="layanan_id[]" class="form-select pilih-layanan" required>
                                <option value="">-- Pilih Layanan --</option>
                                @foreach ($layanans as $layanan)
                                    <option
                                        value="{{ $layanan->id }}"
                                        data-harga="{{ $layanan->harga }}"
                                        data-satuan="{{ $layanan->satuan }}"
                                        {{ $oldId == $layanan->id ? 'selected' : '' }}>
                                        {{ $layanan->nama_layanan }}
                                        (Rp {{ number_format($layanan->harga, 0, ',', '.') }}/{{ $layanan->satuan }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Jumlah</label>
                            <input type="number"
                                name="jumlah[]"
                                class="form-control input-jumlah"
                                min="0.01"
                                step="0.01"
                                value="{{ $oldJumlah[$i] ?? '' }}"
                                placeholder="Masukkan jumlah"
                                required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Subtotal</label>
                            <input type="text"
                                class="form-control subtotal"
                                value="Rp 0"
                                readonly>
                        </div>

                        <div class="col-md-1">
                            <button type="button"
                                class="btn btn-outline-danger hapus-layanan w-100"
                                title="Hapus layanan">
                                &times;
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="bg-light rounded p-3 mt-4">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Total Transaksi</h5>
                    <h4 class="mb-0 text-primary" id="totalHarga">Rp 0</h4>
                </div>
                <small class="text-muted">
                    Total akhir dihitung kembali berdasarkan harga layanan di database.
                </small>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('transaksi.index') }}"
                    class="btn btn-light border">
                    Batal
                </a>

                <button type="submit" class="btn btn-primary">
                    Simpan Transaksi
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const daftar = document.getElementById('daftarLayanan');
    const tombolTambah = document.getElementById('tambahLayanan');
    const totalHarga = document.getElementById('totalHarga');

    function formatRupiah(angka) {
        return 'Rp ' + Math.round(angka).toLocaleString('id-ID');
    }

    function hitungTotal() {
        let total = 0;

        daftar.querySelectorAll('.layanan-item').forEach(function (item) {
            const pilihan = item.querySelector('.pilih-layanan');
            const jumlah = parseFloat(item.querySelector('.input-jumlah').value) || 0;
            const opsi = pilihan.options[pilihan.selectedIndex];

            const harga = parseFloat(opsi?.dataset.harga) || 0;
            const subtotal = harga * jumlah;

            item.querySelector('.subtotal').value = formatRupiah(subtotal);
            total += subtotal;
        });

        totalHarga.textContent = formatRupiah(total);
    }

    function pasangEvent(item) {
        item.querySelector('.pilih-layanan').addEventListener('change', hitungTotal);
        item.querySelector('.input-jumlah').addEventListener('input', hitungTotal);

        item.querySelector('.hapus-layanan').addEventListener('click', function () {
            const semuaItem = daftar.querySelectorAll('.layanan-item');

            if (semuaItem.length > 1) {
                item.remove();
                hitungTotal();
            } else {
                alert('Minimal harus ada satu layanan.');
            }
        });
    }

    tombolTambah.addEventListener('click', function () {
        const contoh = daftar.querySelector('.layanan-item');
        const itemBaru = contoh.cloneNode(true);

        itemBaru.querySelector('.pilih-layanan').selectedIndex = 0;
        itemBaru.querySelector('.input-jumlah').value = '';
        itemBaru.querySelector('.subtotal').value = 'Rp 0';

        daftar.appendChild(itemBaru);
        pasangEvent(itemBaru);
        hitungTotal();
    });

    daftar.querySelectorAll('.layanan-item').forEach(pasangEvent);
    hitungTotal();
});
</script>

@endsection
