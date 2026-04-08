<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class RequestItem extends Model {
    protected $guarded = [];
    public function request() { return $this->belongsTo(MaterialRequest::class, 'request_id'); }
    public function material() { return $this->belongsTo(Material::class); }
}