<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    // Menampilkan semua layanan
    public function index()
    {
        $layanans = Layanan::latest()->get();

        return view('layanan.index', compact('layanans'));
    }

    // Menampilkan form tambah layanan
    public function create()
    {
        return view('layanan.create');
    }

    // Menyimpan layanan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'jenis_layanan' => 'required|in:kiloan,satuan',
            'harga' => 'required|numeric|min:0',
            'satuan' => 'required|string|max:30',
            'estimasi_hari' => 'required|integer|min:1',
            'aktif' => 'required|boolean',
        ]);

        Layanan::create($validated);

        return redirect()
            ->route('layanan.index')
            ->with('success', 'Layanan berhasil ditambahkan!');
    }

    // Menampilkan detail layanan
    public function show(Layanan $layanan)
    {
        return view('layanan.show', compact('layanan'));
    }

    // Menampilkan form edit layanan
    public function edit(Layanan $layanan)
    {
        return view('layanan.edit', compact('layanan'));
    }

    // Memperbarui layanan
    public function update(Request $request, Layanan $layanan)
    {
        $validated = $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'jenis_layanan' => 'required|in:kiloan,satuan',
            'harga' => 'required|numeric|min:0',
            'satuan' => 'required|string|max:30',
            'estimasi_hari' => 'required|integer|min:1',
            'aktif' => 'required|boolean',
        ]);

        $layanan->update($validated);

        return redirect()
            ->route('layanan.index')
            ->with('success', 'Layanan berhasil diperbarui!');
    }

    // Menghapus layanan
    public function destroy(Layanan $layanan)
    {
        $layanan->delete();

        return redirect()
            ->route('layanan.index')
            ->with('success', 'Layanan berhasil dihapus!');
    }
}
