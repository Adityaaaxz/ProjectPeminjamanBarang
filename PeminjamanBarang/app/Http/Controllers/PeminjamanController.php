<?php
// app/Http/Controllers/PeminjamanController.php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\User;
use App\Models\StokBarang;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    /**
     * Display a listing of peminjaman.
     */
    public function index()
    {
        // Ambil semua data peminjaman dengan relasi user dan barang
        $peminjaman = Peminjaman::with(['user', 'barang'])->latest()->get();
        
        // Update status telat untuk setiap peminjaman
        foreach ($peminjaman as $p) {
            $p->updateStatus();
        }

        // Ambil users untuk dropdown - sesuaikan dengan role yang ada di user-management
        $users = User::whereIn('role', ['Member', 'Creator', 'Admin'])->get();
        
        // Ambil barang yang masih tersedia
        $barangs = StokBarang::where('stok', '>', 0)->get();

        // Hitung statistik untuk dashboard
        $totalPinjam = Peminjaman::whereIn('status', ['dipinjam', 'telat'])->count();
        $totalTelat = Peminjaman::where('status', 'telat')->count();
        $totalSelesai = Peminjaman::where('status', 'dikembalikan')->count();

        return view('peminjaman', compact(
            'peminjaman', 
            'users', 
            'barangs',
            'totalPinjam',
            'totalTelat',
            'totalSelesai'
        ));
    }

    /**
     * Store a newly created peminjaman.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'barang_id' => 'required|exists:stok_barang,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
            'tanggal_harus_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'keterangan' => 'nullable|string|max:255'
        ]);

        // Cek ketersediaan stok
        $barang = StokBarang::findOrFail($request->barang_id);
        
        if (!$barang->isStokTersedia($request->jumlah)) {
            return redirect()->back()
                ->with('error', 'Stok barang tidak mencukupi. Stok tersedia: ' . $barang->stok)
                ->withInput();
        }

        // Generate kode peminjaman unik
        $kodePeminjaman = 'PJM' . date('Ymd') . rand(1000, 9999);

        // Kurangi stok barang
        $barang->kurangiStok($request->jumlah);

        // Update status user menjadi sedang pinjam
        $user = User::find($request->user_id);
        $user->status_peminjaman = 'sedang_pinjam';
        $user->save();

        // Buat record peminjaman baru
        Peminjaman::create([
            'kode_peminjaman' => $kodePeminjaman,
            'user_id' => $request->user_id,
            'barang_id' => $request->barang_id,
            'jumlah' => $request->jumlah,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_harus_kembali' => $request->tanggal_harus_kembali,
            'status' => 'dipinjam',
            'keterangan' => $request->keterangan
        ]);

        return redirect()->route('peminjaman.index')
            ->with('success', 'Peminjaman berhasil ditambahkan. Kode: ' . $kodePeminjaman);
    }

    /**
     * Process pengembalian barang.
     */
    public function kembalikan($id)
    {
        // Cari data peminjaman
        $peminjaman = Peminjaman::with(['user', 'barang'])->findOrFail($id);

        // Cek apakah sudah dikembalikan
        if ($peminjaman->status == 'dikembalikan') {
            return redirect()->back()->with('error', 'Barang sudah dikembalikan sebelumnya');
        }

        // Kembalikan stok barang
        $barang = $peminjaman->barang;
        $barang->tambahStok($peminjaman->jumlah);

        // Update status peminjaman
        $peminjaman->status = 'dikembalikan';
        $peminjaman->tanggal_kembali = Carbon::now();
        $peminjaman->save();

        // Cek apakah user masih punya peminjaman aktif
        $masihPinjam = Peminjaman::where('user_id', $peminjaman->user_id)
            ->whereIn('status', ['dipinjam', 'telat'])
            ->exists();

        // Update status user jika sudah tidak ada pinjaman
        if (!$masihPinjam) {
            $user = $peminjaman->user;
            $user->status_peminjaman = 'sudah_kembali';
            $user->save();
        }

        return redirect()->route('peminjaman.index')
            ->with('success', 'Barang berhasil dikembalikan');
    }

    /**
     * Remove the specified peminjaman.
     */
    public function destroy($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        // Cek status peminjaman
        if ($peminjaman->status != 'dikembalikan') {
            // Kembalikan stok dulu jika masih dipinjam
            $barang = StokBarang::find($peminjaman->barang_id);
            if ($barang) {
                $barang->tambahStok($peminjaman->jumlah);
            }
        }

        // Hapus data peminjaman
        $peminjaman->delete();

        return redirect()->route('peminjaman.index')
            ->with('success', 'Data peminjaman berhasil dihapus');
    }

    /**
     * Get detail peminjaman by ID (for AJAX).
     */
    public function show($id)
    {
        $peminjaman = Peminjaman::with(['user', 'barang'])->findOrFail($id);
        return response()->json($peminjaman);
    }

    /**
     * Get laporan peminjaman per periode.
     */
    public function laporan(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date'
        ]);

        $laporan = Peminjaman::with(['user', 'barang'])
            ->whereBetween('tanggal_pinjam', [$request->start_date, $request->end_date])
            ->get();

        return response()->json($laporan);
    }
}