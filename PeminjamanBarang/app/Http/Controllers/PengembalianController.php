<?php
// app/Http/Controllers/PengembalianController.php

namespace App\Http\Controllers;

use App\Models\Pengembalian;
use App\Models\Peminjaman;
use App\Models\User;
use App\Models\StokBarang;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PengembalianController extends Controller
{
    /**
     * Display a listing of pengembalian.
     */
    public function index()
    {
        // Ambil semua data pengembalian dengan relasi
        $pengembalians = Pengembalian::with(['peminjaman', 'user', 'barang'])
            ->latest()
            ->get();

        // Ambil data peminjaman yang aktif (belum dikembalikan)
        $peminjamanAktif = Peminjaman::with(['user', 'barang'])
            ->whereIn('status', ['dipinjam', 'telat'])
            ->get();

        // Update status telat untuk peminjaman aktif
        foreach ($peminjamanAktif as $p) {
            $p->updateStatus();
        }

        // Hitung statistik
        $totalPengembalian = Pengembalian::count();
        $totalDenda = Pengembalian::sum('denda');
        $tepatWaktu = Pengembalian::where('status', 'tepat_waktu')->count();
        $terlambat = Pengembalian::where('status', 'terlambat')->count();

        return view('pengembalian', compact(
            'pengembalians',
            'peminjamanAktif',
            'totalPengembalian',
            'totalDenda',
            'tepatWaktu',
            'terlambat'
        ));
    }

    /**
     * Get detail peminjaman by ID for AJAX.
     */
    public function getDetailPeminjaman($id)
    {
        try {
            $peminjaman = Peminjaman::with(['user', 'barang'])->findOrFail($id);

            // Cek apakah sudah dikembalikan
            if ($peminjaman->status == 'dikembalikan') {
                return response()->json([
                    'success' => false,
                    'message' => 'Barang ini sudah dikembalikan sebelumnya'
                ], 400);
            }

            // Hitung denda jika hari ini melewati batas
            $hariIni = Carbon::now()->startOfDay();
            $batasKembali = Carbon::parse($peminjaman->tanggal_harus_kembali)->startOfDay();
            $denda = 0;

            if ($hariIni->gt($batasKembali)) {
                $hariTelat = $batasKembali->diffInDays($hariIni);
                $denda = $hariTelat * 5000; // Rp 5.000 per hari
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $peminjaman->id,
                    'kode_peminjaman' => $peminjaman->kode_peminjaman,
                    'user_id' => $peminjaman->user_id,
                    'user_name' => $peminjaman->user->name,
                    'user_role' => $peminjaman->user->role,
                    'barang_id' => $peminjaman->barang_id,
                    'barang_name' => $peminjaman->barang->nama_barang,
                    'barang_type' => $peminjaman->barang->type_barang,
                    'jumlah' => $peminjaman->jumlah,
                    'tanggal_pinjam' => $peminjaman->tanggal_pinjam->format('Y-m-d'),
                    'tanggal_harus_kembali' => $peminjaman->tanggal_harus_kembali->format('Y-m-d'),
                    'status' => $peminjaman->status,
                    'denda' => $denda
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data peminjaman tidak ditemukan'
            ], 404);
        }
    }

    /**
     * Store a newly created pengembalian.
     */
    public function store(Request $request)
    {
        $request->validate([
            'peminjaman_id' => 'required|exists:peminjamans,id',
            'tanggal_pengembalian' => 'required|date',
            'keterangan' => 'nullable|string|max:255'
        ]);

        try {
            // Cari data peminjaman
            $peminjaman = Peminjaman::with(['user', 'barang'])->findOrFail($request->peminjaman_id);

            // Cek apakah sudah dikembalikan
            if ($peminjaman->status == 'dikembalikan') {
                return redirect()->back()
                    ->with('error', 'Barang ini sudah dikembalikan sebelumnya')
                    ->withInput();
            }

            // Proses pengembalian menggunakan method di model
            $pengembalian = $peminjaman->prosesPengembalian(
                $request->tanggal_pengembalian,
                $request->keterangan
            );

            $message = 'Pengembalian berhasil diproses. Kode: ' . $pengembalian->kode_pengembalian;
            if ($pengembalian->denda > 0) {
                $message .= ' (Denda: Rp ' . number_format($pengembalian->denda, 0, ',', '.') . ')';
            }

            return redirect()->route('pengembalian.index')
                ->with('success', $message);
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified pengembalian.
     */
    public function show($id)
    {
        try {
            $pengembalian = Pengembalian::with(['peminjaman', 'user', 'barang'])->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $pengembalian
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data pengembalian tidak ditemukan'
            ], 404);
        }
    }

    /**
     * Remove the specified pengembalian.
     */
    public function destroy($id)
    {
        try {
            $pengembalian = Pengembalian::findOrFail($id);

            // Hapus data pengembalian
            $pengembalian->delete();

            return redirect()->route('pengembalian.index')
                ->with('success', 'Data pengembalian berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->route('pengembalian.index')
                ->with('error', 'Gagal menghapus data pengembalian');
        }
    }

    /**
     * Generate laporan pengembalian per periode.
     */
    public function laporan(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date'
        ]);

        $laporan = Pengembalian::with(['peminjaman', 'user', 'barang'])
            ->whereBetween('tanggal_pengembalian', [$request->start_date, $request->end_date])
            ->get();

        $totalDenda = $laporan->sum('denda');
        $totalTepatWaktu = $laporan->where('status', 'tepat_waktu')->count();
        $totalTerlambat = $laporan->where('status', 'terlambat')->count();

        return response()->json([
            'success' => true,
            'data' => $laporan,
            'summary' => [
                'total_pengembalian' => $laporan->count(),
                'total_denda' => $totalDenda,
                'tepat_waktu' => $totalTepatWaktu,
                'terlambat' => $totalTerlambat
            ]
        ]);
    }
}
