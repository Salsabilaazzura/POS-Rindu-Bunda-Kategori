<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// tambahan
use Illuminate\Support\Facades\DB;

class Kategori extends Model
{
    use HasFactory;

    protected $table = 'kategori'; // disesuaikan ke tabel kategori

    protected $primaryKey = 'id_kategori';

    protected $guarded = [];

    public static function getKodeKategori()
    {
        // query kode kategori
        $sql = "SELECT IFNULL(MAX(kode_kategori), 'KT000') as kode_kategori 
                FROM kategori ";
        $kodekategori = DB::select($sql);

        // cacah hasilnya
        foreach ($kodekategori as $kdkat) {
            $kd = $kdkat->kode_kategori;
        }

        // Mengambil substring tiga digit akhir dari string KT000
        $noawal = substr($kd,-3);
        $noakhir = $noawal+1;
        $noakhir = 'KT'.str_pad($noakhir,3,"0",STR_PAD_LEFT);
        return $noakhir;
    }

    // mutator (kalau ada field angka di kategori, misalnya biaya dll)
    public function setDeskripsiKategoriAttribute($value)
    {
        $this->attributes['deskripsi_kategori'] = $value;
    }
}