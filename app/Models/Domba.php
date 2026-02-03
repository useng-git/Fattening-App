<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Domba extends Model
{
    protected $fillable = [
        'nama_domba',
        'jenis_kelamin',
        'tanggal_lahir',
        'induk',
        'catatan'
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    public function rekamBobots(): HasMany
    {
        return $this->hasMany(RekamBobot::class);
    }

    public function getBobotTerakhirAttribute()
    {
        return $this->rekamBobots()->latest()->first()?->bobot ?? 0;
    }

    // Method untuk mendapatkan umur dalam bulan dan hari
    public function getUmurBulanAttribute()
    {
        if (!$this->tanggal_lahir) return null;
        
        $sekarang = now();
        $lahir = $this->tanggal_lahir;
        
        // Hitung selisih tahun, bulan, dan hari
        $umur = $lahir->diff($sekarang);
        
        // Jika lebih dari 1 tahun, hitung bulan saja
        if ($umur->y > 0) {
            // Total bulan = tahun * 12 + bulan
            $totalBulan = ($umur->y * 12) + $umur->m;
            return $totalBulan . ' bulan';
        } else {
            // Jika kurang dari 1 tahun, tampilkan bulan dan hari
            if ($umur->m > 0) {
                return $umur->m . ' bulan ' . $umur->d . ' hari';
            } else {
                return $umur->d . ' hari';
            }
        }
    }

    // Method untuk format umur lengkap
    public function getUmurLengkapAttribute()
    {
        if (!$this->tanggal_lahir) return '-';
        
        $sekarang = now();
        $lahir = $this->tanggal_lahir;
        $umur = $lahir->diff($sekarang);
        
        $result = [];
        
        if ($umur->y > 0) {
            $result[] = $umur->y . ' tahun';
        }
        if ($umur->m > 0) {
            $result[] = $umur->m . ' bulan';
        }
        if ($umur->d > 0) {
            $result[] = $umur->d . ' hari';
        }
        
        return implode(' ', $result);
    }

    // Method untuk mendapatkan hanya bulan (untuk sorting/filter)
    public function getUmurDalamBulanAttribute()
    {
        if (!$this->tanggal_lahir) return null;
        
        $sekarang = now();
        $lahir = $this->tanggal_lahir;
        $umur = $lahir->diff($sekarang);
        
        // Hitung total bulan (termasuk tahun dikonversi ke bulan)
        return ($umur->y * 12) + $umur->m;
    }
}