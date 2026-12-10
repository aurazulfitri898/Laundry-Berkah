<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        $query = Transaksi::with([
            'pelanggan',
            'detailTransaksis.layanan',
            'pembayaran'
        ]);

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate(
                'tanggal_masuk',
                '>=',
                $request->tanggal_mulai
            );
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate(
                'tanggal_masuk',
                '<=',
                $request->tanggal_selesai
            );
        }

        $transaksis = $query->latest()->get();

        $totalTransaksi = $transaksis->count();

        $totalPendapatan = $transaksis
            ->where('status', '!=', 'dibatalkan')
            ->sum('total_harga');

        $jumlahMenunggu = $transaksis
            ->where('status', 'menunggu')
            ->count();

        $jumlahDiproses = $transaksis
            ->where('status', 'diproses')
            ->count();

        $jumlahSelesai = $transaksis
            ->where('status', 'selesai')
            ->count();

        $jumlahDiambil = $transaksis
            ->where('status', 'diambil')
            ->count();

        $jumlahDibatalkan = $transaksis
            ->where('status', 'dibatalkan')
            ->count();

        $totalPembayaran = $transaksis
            ->sum(function ($transaksi) {
                return $transaksi->pembayaran
                    ? $transaksi->pembayaran->jumlah_bayar
                    : 0;
            });

        return view('report.index', compact(
            'transaksis',
            'totalTransaksi',
            'totalPendapatan',
            'totalPembayaran',
            'jumlahMenunggu',
            'jumlahDiproses',
            'jumlahSelesai',
            'jumlahDiambil',
            'jumlahDibatalkan'
        ));
    }
}
