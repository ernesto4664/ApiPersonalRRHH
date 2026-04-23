<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comuna extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'region_id'];

    // Relación inversa con Region
    public function region()
    {
        return $this->belongsTo(Region::class);
    }
}