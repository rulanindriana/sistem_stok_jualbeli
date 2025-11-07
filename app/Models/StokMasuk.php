<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StokMasuk extends Model
{
    protected $table = 'stok_masuk';
    protected $fillable = ['product_id', 'jumlah', 'keterangan', 'tanggal'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
