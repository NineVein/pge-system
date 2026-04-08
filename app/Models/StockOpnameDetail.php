<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class StockOpnameDetail extends Model {
    protected $guarded = [];
    public function stockOpname() { return $this->belongsTo(StockOpname::class); }
    public function material() { return $this->belongsTo(Material::class); }
    public function location() { return $this->belongsTo(Location::class); }
}