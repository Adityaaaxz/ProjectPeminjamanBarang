<?php
// app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\StokBarang;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik User
        $totalUser = User::count();
        $userBulanLalu = User::whereMonth('created_at', Carbon::now()->subMonth()->month)->count();
        $userBulanIni = User::whereMonth('created_at', Carbon::now()->month)->count();
        $userIncrease = $userBulanLalu > 0 ? round(($userBulanIni - $userBulanLalu) / $userBulanLalu * 100) : 0;

        // Statistik Barang
        $totalBarang = StokBarang::count();
        $barangTersedia = StokBarang::where('stok', '>', 0)->count();
        $stokMenipis = StokBarang::whereColumn('stok', '<=', 'stok_minimum')->where('stok', '>', 0)->get();
        $stokMenipisCount = $stokMenipis->count();

        // Statistik Peminjaman
        $sedangDipinjam = Peminjaman::whereIn('status', ['dipinjam', 'telat'])->count();
        $telat = Peminjaman::where('status', 'telat')->count();
        $selesai = Peminjaman::where('status', 'dikembalikan')->count();
        $totalPeminjaman = Peminjaman::count();
        
        // Peminjaman bulan ini
        $peminjamanBulanIni = Peminjaman::whereMonth('created_at', Carbon::now()->month)->count();
        
        // Peminjaman terbaru (5 data)
        $peminjamanTerbaru = Peminjaman::with(['user', 'barang'])
            ->latest()
            ->limit(5)
            ->get();

        // Data untuk chart (6 bulan terakhir)
        $chartLabels = [];
        $chartData = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $bulan = Carbon::now()->subMonths($i);
            $chartLabels[] = $bulan->format('M');
            $chartData[] = Peminjaman::whereMonth('created_at', $bulan->month)
                ->whereYear('created_at', $bulan->year)
                ->count();
        }

        // Kategori Barang
        $kategoriBarang = StokBarang::select('type_barang')
            ->selectRaw('count(*) as total')
            ->groupBy('type_barang')
            ->pluck('total', 'type_barang')
            ->toArray();

        // Aktivitas Terbaru
        $aktivitasTerbaru = [];
        
        // Ambil 5 peminjaman terakhir untuk aktivitas
        $peminjamanAktivitas = Peminjaman::with('user')
            ->latest()
            ->limit(3)
            ->get();
            
        foreach ($peminjamanAktivitas as $p) {
            $aktivitasTerbaru[] = [
                'pesan' => "Peminjaman baru oleh {$p->user->name}",
                'waktu' => $p->created_at->diffForHumans(),
                'color' => 'info'
            ];
        }
        
        // Ambil 2 pengembalian terakhir
        $pengembalianAktivitas = Pengembalian::with('user')
            ->latest()
            ->limit(2)
            ->get();
            
        foreach ($pengembalianAktivitas as $p) {
            $aktivitasTerbaru[] = [
                'pesan' => "Pengembalian barang oleh {$p->user->name}" . ($p->denda > 0 ? " (Denda: Rp " . number_format($p->denda, 0, ',', '.') . ")" : ""),
                'waktu' => $p->created_at->diffForHumans(),
                'color' => $p->denda > 0 ? 'warning' : 'success'
            ];
        }
        
        // Urutkan berdasarkan waktu
        usort($aktivitasTerbaru, function($a, $b) {
            return strtotime($b['waktu']) - strtotime($a['waktu']);
        });
        
        // Ambil 5 aktivitas terbaru
        $aktivitasTerbaru = array_slice($aktivitasTerbaru, 0, 5);

        return view('dashboard', compact(
            'totalUser',
            'userIncrease',
            'totalBarang',
            'barangTersedia',
            'sedangDipinjam',
            'telat',
            'selesai',
            'totalPeminjaman',
            'peminjamanBulanIni',
            'peminjamanTerbaru',
            'stokMenipis',
            'stokMenipisCount',
            'chartLabels',
            'chartData',
            'kategoriBarang',
            'aktivitasTerbaru'
        ));
    }
}