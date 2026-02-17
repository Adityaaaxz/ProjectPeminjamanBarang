<?php
// app/Models/StokBarang.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StokBarang extends Model
{
    use HasFactory;

    protected $table = 'stok_barang';
    
    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'type_barang',
        'stok',
        'stok_minimum',
        'satuan',
        'foto',
        'deskripsi',
        'lokasi_penyimpanan'
    ];

    /**
     * Relasi ke Peminjaman
     */
    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'barang_id');
    }

    /**
     * Relasi ke Pengembalian
     */
    public function pengembalian()
    {
        return $this->hasMany(Pengembalian::class, 'barang_id');
    }

    /**
     * Cek apakah stok tersedia
     */
    public function isStokTersedia($jumlah)
    {
        return $this->stok >= $jumlah;
    }

    /**
     * Kurangi stok
     */
    public function kurangiStok($jumlah)
    {
        if (!$this->isStokTersedia($jumlah)) {
            throw new \Exception("Stok tidak mencukupi. Stok tersedia: {$this->stok}");
        }
        
        $this->stok -= $jumlah;
        $this->save();
        
        return $this;
    }

    /**
     * Tambah stok
     */
    public function tambahStok($jumlah)
    {
        $this->stok += $jumlah;
        $this->save();
        
        return $this;
    }

    /**
     * Cek apakah stok menipis
     */
    public function isStokMenipis()
    {
        return $this->stok <= $this->stok_minimum;
    }

    /**
     * Generate kode barang otomatis
     */
    public static function generateKode()
    {
        $last = self::latest()->first();
        $number = $last ? intval(substr($last->kode_barang, -4)) + 1 : 1;
        return 'BRG' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Scope untuk barang tersedia
     */
    public function scopeTersedia($query)
    {
        return $query->where('stok', '>', 0);
    }
}