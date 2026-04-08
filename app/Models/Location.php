<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model {
    protected $guarded = []; // Mengizinkan semua field diisi massal
    
    public function stocks() {
        return $this->hasMany(Stock::class);
    }
}