<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Retur extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id',
        'mitra_store_id',
        'jumlah',
        'catatan',
        'bukti_foto',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function mitraStore()
    {
        return $this->belongsTo(MitraStore::class);
    }

}
