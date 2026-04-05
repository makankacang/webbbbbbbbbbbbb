<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class DashboardData extends Model
{
    /**
     * Koneksi database (pastikan sesuai di config/database.php)
     */
    protected $connection = 'mongodb';

    /**
     * Nama koleksi di MongoDB (Sesuaikan dengan yang ada di Atlas/Compass)
     */
    protected $collection = 'dashboarddata'; 

    /**
     * MongoDB menggunakan _id (ObjectId) secara default
     */
    protected $primaryKey = '_id';
    protected $keyType = 'string';

    /**
     * Kolom yang boleh diisi (Mass Assignment)
     */
    protected $fillable = [
        'nama_data', 
        'tipe_data', 
        'detail'
    ];

    /**
     * CASTING: Cukup gunakan ini untuk menangani JSON/Array secara otomatis.
     * Ini akan memastikan 'detail' selalu keluar sebagai array di Controller.
     */
    protected $casts = [
        'detail' => 'array',
    ];

    /**
     * Kita gunakan default attributes agar 'detail' tidak null saat data baru dibuat.
     * Ini lebih ringan daripada menggunakan Accessor manual.
     */
    protected $attributes = [
        'detail' => '[]', // Inisialisasi sebagai string JSON array kosong
    ];

    /**
     * Jika Anda tetap ingin menggunakan Accessor untuk keamanan ekstra, 
     * gunakan pengecekan simpel ini tanpa perlu json_decode manual 
     * karena sudah ditangani oleh $casts.
     */
    public function getDetailAttribute($value)
    {
        return $value ?? [];
    }
}