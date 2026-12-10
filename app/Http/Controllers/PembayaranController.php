<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    // Menampilkan semua pembayaran
    public function index()
    {
        $pembayarans = Pembayaran::with([
            'transaksi.pelanggan'
        ])->latest()->get();

        return view('pembayaran.index', compact('pembayarans'));
    }

    // Menampilkan form tambah pembayaran
    public function create()
    {
        $transaksis = Transaksi::with('pelanggan')
            ->latest()
            ->get();

        return view('pembayaran.create', compact('transaksis'));
    }

    // Menyimpan pembayaran baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'transaksi_id' => 'required|exists:transaksis,id',
            'jumlah_bayar' => 'required|numeric|gt:0',
            'metode_pembayaran' => 'required|in:tunai,transfer,qris',
            'tanggal_bayar' => 'nullable|date',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $transaksi = Transaksi::findOrFail(
            $validated['transaksi_id']
        );

        if ($validated['jumlah_bayar'] > $transaksi->total_harga) {
            return back()
                ->withInput()
                ->withErrors([
                    'jumlah_bayar' => 'Jumlah pembayaran tidak boleh melebihi total transaksi.'
                ]);
        }

        // Menentukan status pembayaran otomatis
        $validated['status_pembayaran'] =
            $validated['jumlah_bayar'] >= $transaksi->total_harga
                ? 'lunas'
                : 'dp';

        Pembayaran::create($validated);

        return redirect()
            ->route('pembayaran.index')
            ->with('success', 'Pembayaran berhasil ditambahkan!');
    }

    // Menampilkan detail pembayaran
    public function show(Pembayaran $pembayaran)
    {
        $pembayaran->load('transaksi.pelanggan');

        return view('pembayaran.show', compact('pembayaran'));
    }

    // Menampilkan form edit pembayaran
    public function edit(Pembayaran $pembayaran)
    {
        $transaksis = Transaksi::with('pelanggan')
            ->latest()
            ->get();

        return view(
            'pembayaran.edit',
            compact('pembayaran', 'transaksis')
        );
    }

    // Memperbarui pembayaran
    public function update(
        Request $request,
        Pembayaran $pembayaran
    ) {
        $validated = $request->validate([
            'transaksi_id' => 'required|exists:transaksis,id',
            'jumlah_bayar' => 'required|numeric|gt:0',
            'metode_pembayaran' => 'required|in:tunai,transfer,qris',
            'tanggal_bayar' => 'nullable|date',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $transaksi = Transaksi::findOrFail(
            $validated['transaksi_id']
        );

        if ($validated['jumlah_bayar'] > $transaksi->total_harga) {
            return back()
                ->withInput()
                ->withErrors([
                    'jumlah_bayar' => 'Jumlah pembayaran tidak boleh melebihi total transaksi.'
                ]);
        }

        // Memperbarui status secara otomatis
        $validated['status_pembayaran'] =
            $validated['jumlah_bayar'] >= $transaksi->total_harga
                ? 'lunas'
                : 'dp';

        $pembayaran->update($validated);

        return redirect()
            ->route('pembayaran.index')
            ->with('success', 'Pembayaran berhasil diperbarui!');
    }

    // Menghapus pembayaran
    public function destroy(Pembayaran $pembayaran)
    {
        $pembayaran->delete();

        return redirect()
            ->route('pembayaran.index')
            ->with('success', 'Pembayaran berhasil dihapus!');
    }
}
