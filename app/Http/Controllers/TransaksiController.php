<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Pelanggan;
use App\Models\Layanan;
use App\Models\DetailTransaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    // Menampilkan semua transaksi
    public function index()
    {
        $transaksis = Transaksi::with([
            'pelanggan',
            'detailTransaksis.layanan'
        ])
        ->latest()
        ->get();

        return view('transaksi.index', compact('transaksis'));
    }

    // Menampilkan form tambah transaksi
    public function create()
    {
        $pelanggans = Pelanggan::orderBy('nama_pelanggan')->get();

        $layanans = Layanan::where('aktif', true)
            ->orderBy('nama_layanan')
            ->get();

        return view('transaksi.create', compact(
            'pelanggans',
            'layanans'
        ));
    }

    // Menyimpan transaksi baru beserta detail layanan
    public function store(Request $request)
    {
        $validated = $request->validate([
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'tanggal_masuk' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_masuk',
            'status' => 'required|in:menunggu,diproses,selesai,diambil,dibatalkan',
            'catatan' => 'nullable|string',

            'layanan_id' => 'required|array|min:1',
            'layanan_id.*' => 'required|exists:layanans,id',

            'jumlah' => 'required|array|min:1',
            'jumlah.*' => 'required|numeric|gt:0',
        ]);

        if (count($validated['layanan_id']) !== count($validated['jumlah'])) {
            return back()
                ->withInput()
                ->withErrors([
                    'jumlah' => 'Jumlah layanan dan kuantitas tidak sesuai.'
                ]);
        }

        DB::transaction(function () use ($validated) {

            // Membuat transaksi utama
            $transaksi = Transaksi::create([
                'kode_transaksi' => 'TRX-' .
                    now()->format('YmdHis') . '-' .
                    strtoupper(Str::random(4)),

                'pelanggan_id' => $validated['pelanggan_id'],
                'tanggal_masuk' => $validated['tanggal_masuk'],
                'tanggal_selesai' => $validated['tanggal_selesai'] ?? null,
                'status' => $validated['status'],
                'catatan' => $validated['catatan'] ?? null,
                'total_harga' => 0,
            ]);

            $totalHarga = 0;

            // Menyimpan setiap layanan transaksi
            foreach ($validated['layanan_id'] as $index => $layananId) {

                $layanan = Layanan::findOrFail($layananId);

                $jumlah = $validated['jumlah'][$index];

                // Harga diambil langsung dari database layanan
                $harga = $layanan->harga;

                $subtotal = $harga * $jumlah;

                DetailTransaksi::create([
                    'transaksi_id' => $transaksi->id,
                    'layanan_id' => $layanan->id,
                    'jumlah' => $jumlah,
                    'harga' => $harga,
                    'subtotal' => $subtotal,
                ]);

                $totalHarga += $subtotal;
            }

            // Memperbarui total harga transaksi
            $transaksi->update([
                'total_harga' => $totalHarga
            ]);
        });

        return redirect()
            ->route('transaksi.index')
            ->with('success', 'Transaksi berhasil ditambahkan dan total harga berhasil dihitung!');
    }

    // Menampilkan detail transaksi
    public function show(Transaksi $transaksi)
    {
        $transaksi->load([
            'pelanggan',
            'detailTransaksis.layanan',
            'pembayaran'
        ]);

        return view('transaksi.show', compact('transaksi'));
    }

    // Menampilkan form edit transaksi
    public function edit(Transaksi $transaksi)
    {
        $pelanggans = Pelanggan::orderBy('nama_pelanggan')->get();

        return view('transaksi.edit', compact(
            'transaksi',
            'pelanggans'
        ));
    }

    // Memperbarui informasi transaksi
    public function update(Request $request, Transaksi $transaksi)
    {
        $validated = $request->validate([
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'tanggal_masuk' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_masuk',
            'status' => 'required|in:menunggu,diproses,selesai,diambil,dibatalkan',
            'catatan' => 'nullable|string',
        ]);

        $transaksi->update($validated);

        return redirect()
            ->route('transaksi.index')
            ->with('success', 'Transaksi berhasil diperbarui!');
    }

    // Menghapus transaksi
    public function destroy(Transaksi $transaksi)
    {
        $transaksi->delete();

        return redirect()
            ->route('transaksi.index')
            ->with('success', 'Transaksi berhasil dihapus!');
    }
}
