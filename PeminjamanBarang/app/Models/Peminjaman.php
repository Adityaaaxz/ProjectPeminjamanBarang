<?php
// app/Models/Peminjaman.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjamans';

    protected $fillable = [
        'kode_peminjaman',
        'user_id',
        'barang_id',
        'jumlah',
        'tanggal_pinjam',
        'tanggal_harus_kembali',
        'tanggal_kembali',
        'status',
        'keterangan'
    ];

    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_harus_kembali' => 'date',
        'tanggal_kembali' => 'date'
    ];

    /**
     * Relasi ke User
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi ke StokBarang
     */
    public function barang()
    {
        return $this->belongsTo(StokBarang::class, 'barang_id');
    }

    /**
     * Relasi ke Pengembalian (One to One)
     */
    public function pengembalian()
    {
        return $this->hasOne(Pengembalian::class, 'peminjaman_id');
    }

    /**
     * Update status telat otomatis
     */
    public function updateStatus()
    {
        if ($this->status == 'dipinjam') {
            $hariIni = Carbon::now()->startOfDay();
            $batasKembali = Carbon::parse($this->tanggal_harus_kembali)->startOfDay();

            if ($hariIni->gt($batasKembali)) {
                $this->status = 'telat';
                $this->save();

                if ($this->user) {
                    $this->user->status_peminjaman = 'telat';
                    $this->user->save();
                }
            }
        }

        return $this;
    }

    /**
     * Cek apakah sudah dikembalikan
     */
    public function isDikembalikan()
    {
        return $this->status == 'dikembalikan';
    }

    /**
     * Cek apakah telat
     */
    public function isTelat()
    {
        if ($this->isDikembalikan()) {
            return false;
        }

        $hariIni = Carbon::now()->startOfDay();
        $batasKembali = Carbon::parse($this->tanggal_harus_kembali)->startOfDay();

        return $hariIni->gt($batasKembali);
    }

    /**
     * Hitung denda berdasarkan tanggal kembali
     */
    public function hitungDenda($tanggal_kembali = null, $dendaPerHari = 5000)
    {
        $tanggalKembali = $tanggal_kembali ? Carbon::parse($tanggal_kembali) : Carbon::now();
        $harusKembali = Carbon::parse($this->tanggal_harus_kembali);

        if ($tanggalKembali->gt($harusKembali)) {
            $hariTelat = $harusKembali->diffInDays($tanggalKembali);
            return $hariTelat * $dendaPerHari;
        }

        return 0;
    }

    /**
     * Proses pengembalian barang
     */
    public function prosesPengembalian($tanggalKembali = null, $keterangan = null)
    {
        $tanggalKembali = $tanggalKembali ? Carbon::parse($tanggalKembali) : Carbon::now();
        $denda = $this->hitungDenda($tanggalKembali);
        $statusPengembalian = $denda > 0 ? 'terlambat' : 'tepat_waktu';

        // Kembalikan stok barang
        if ($this->barang) {
            $this->barang->tambahStok($this->jumlah);
        }

        // Update status peminjaman
        $this->status = 'dikembalikan';
        $this->tanggal_kembali = $tanggalKembali;
        $this->save();

        // Update status user
        $masihPinjam = self::where('user_id', $this->user_id)
            ->whereIn('status', ['dipinjam', 'telat'])
            ->exists();

        if (!$masihPinjam && $this->user) {
            $this->user->status_peminjaman = 'sudah_kembali';
            $this->user->save();
        }

        // Buat record pengembalian
        return $this->pengembalian()->create([
            'kode_pengembalian' => Pengembalian::generateKode(),
            'user_id' => $this->user_id,
            'barang_id' => $this->barang_id,
            'jumlah' => $this->jumlah,
            'tanggal_pengembalian' => $tanggalKembali,
            'denda' => $denda,
            'keterangan' => $keterangan,
            'status' => $statusPengembalian
        ]);
    }

    /**
     * Scope untuk peminjaman aktif (dipinjam atau telat)
     */
    public function scopeAktif($query)
    {
        return $query->whereIn('status', ['dipinjam', 'telat']);
    }

    /**
     * Scope untuk peminjaman selesai (dikembalikan)
     */
    public function scopeSelesai($query)
    {
        return $query->where('status', 'dikembalikan');
    }

    /**
     * Scope untuk peminjaman telat
     */
    public function scopeTelat($query)
    {
        return $query->where('status', 'telat');
    }

    /**
     * Generate kode peminjaman otomatis
     */
    public static function generateKode()
    {
        $last = self::latest()->first();
        $number = $last ? intval(substr($last->kode_peminjaman, -4)) + 1 : 1;
        return 'PJM' . date('Ymd') . str_pad($number, 4, '0', STR_PAD_LEFT);
    }
}