<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class MaterialRequest extends Model {
    protected $table = 'requests'; // Mapping ke tabel requests di database
    protected $guarded = [];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function items() {
        return $this->hasMany(RequestItem::class, 'request_id');
    }
}