<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = ['user_id', 'mitra_store_id', 'tanggal', 'keterangan'];
    protected $casts = [
        'tanggal' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function mitraStore()
    {
        return $this->belongsTo(MitraStore::class);
    }

    public function details()
    {
        return $this->hasMany(TransactionDetail::class);
    }


    public function toko()
    {
        return $this->belongsTo(MitraStore::class, 'toko_id');
    }

    
}
