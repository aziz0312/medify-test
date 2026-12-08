<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResepItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'kunjungan_id',
        'master_item_id',
        'qty',
        'harga_satuan',
        'subtotal',
        'aturan_pakai',
    ];

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class);
    }

    public function masterItem()
    {
        return $this->belongsTo(MasterItem::class);
    }
}
