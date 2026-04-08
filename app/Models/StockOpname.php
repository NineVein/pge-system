<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class StockOpname extends Model {
    protected $guarded = [];
    public function details() { return $this->hasMany(StockOpnameDetail::class); }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
}