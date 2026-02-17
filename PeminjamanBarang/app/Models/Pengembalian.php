<?php
// app/Models/Pengembalian.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Pengembalian extends Model
{
    use HasFactory;

    protected $table = 'pengembalians';
    
    protected $fillable = [
        'kode_pengembalian',
        'peminjaman_id',
        'user_id',
        'barang_id',
        'jumlah',
        'tanggal_pengembalian',
        'denda',
        'keterangan',
        'status'
    ];

    protected $casts = [
        'tanggal_pengembalian' => 'date',
        'denda' => 'integer'
    ];

    /**
     * Relasi ke Peminjaman (One to One)
     */
    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class, 'peminjaman_id');
    }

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
     * Generate kode pengembalian otomatis
     */
    public static function generateKode()
    {
        $last = self::latest()->first();
        $number = $last ? intval(substr($last->kode_pengembalian, -4)) + 1 : 1;
        return 'KMB' . date('Ymd') . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Hitung denda
     */
    public static function hitungDenda($tanggalHarusKembali, $tanggalKembali, $dendaPerHari = 5000)
    {
        $harusKembali = Carbon::parse($tanggalHarusKembali)->startOfDay();
        $kembali = Carbon::parse($tanggalKembali)->startOfDay();
        
        if ($kembali->gt($harusKembali)) {
            $hariTelat = $harusKembali->diffInDays($kembali);
            return $hariTelat * $dendaPerHari;
        }
        
        return 0;
    }

    /**
     * Scope untuk pengembalian tepat waktu
     */
    public function scopeTepatWaktu($query)
    {
        return $query->where('status', 'tepat_waktu');
    }

    /**
     * Scope untuk pengembalian terlambat
     */
    public function scopeTerlambat($query)
    {
        return $query->where('status', 'terlambat');
    }

    /**
     * Scope untuk pengembalian dalam rentang tanggal
     */
    public function scopeInRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('tanggal_pengembalian', [$startDate, $endDate]);
    }

    /**
     * Scope untuk pengembalian berdasarkan user
     */
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope untuk pengembalian berdasarkan barang
     */
    public function scopeByBarang($query, $barangId)
    {
        return $query->where('barang_id', $barangId);
    }
}