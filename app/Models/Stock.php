<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Stock extends Model {
    protected $guarded = [];

    public function material() {
        return $this->belongsTo(Material::class);
    }

    public function location() {
        return $this->belongsTo(Location::class);
    }
}