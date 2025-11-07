<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MitraStore extends Model
{
    protected $fillable = ['kode', 'nama', 'alamat', 'maps_url'];

        public function transactions()
    {
        return $this->hasMany(\App\Models\Transaction::class);
    }
}
