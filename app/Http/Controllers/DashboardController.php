<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Transaksi;
use App\Models\Pembayaran;
use App\Models\Layanan;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlahPelanggan = Pelanggan::count();

        $jumlahTransaksi = Transaksi::count();

        $pesananAktif = Transaksi::whereIn('status', [
            'menunggu',
            'diproses'
        ])->count();

        $totalPendapatan = Pembayaran::whereIn(
            'status_pembayaran',
            ['dp', 'lunas']
        )->sum('jumlah_bayar');

        $jumlahLayanan = Layanan::count();

        $transaksiTerbaru = Transaksi::with('pelanggan')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'jumlahPelanggan',
            'jumlahTransaksi',
            'pesananAktif',
            'totalPendapatan',
            'jumlahLayanan',
            'transaksiTerbaru'
        ));
    }
}
