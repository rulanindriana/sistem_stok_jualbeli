<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StokKeluar extends Model
{
    protected $table = 'stok_keluar';
    protected $fillable = ['product_id', 'toko_mitra_id', 'pengirim_id', 'jumlah', 'keterangan', 'tanggal'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function toko(): BelongsTo
    {
        return $this->belongsTo(MitraStore::class, 'toko_mitra_id');
    }

    public function pengirim(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pengirim_id');
    }
}

