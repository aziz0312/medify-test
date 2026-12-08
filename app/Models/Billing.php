<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Billing extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_invoice',
        'kunjungan_id',
        'total_jasa',
        'total_obat',
        'total_tagihan',
        'status_bayar',
        'metode_bayar',
        'tanggal_bayar',
    ];

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class);
    }
}
