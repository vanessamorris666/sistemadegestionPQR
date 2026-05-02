<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Multa extends Model
{
    use HasFactory;

    protected $fillable = [
        'queja_id',
        'infraccion_id',
        'monto_final',
    ];

    // Relación con Queja
    public function queja()
    {
        return $this->belongsTo(Queja::class);
    }

    // Relación con Infraccion
    public function infraccion()
    {
        return $this->belongsTo(Infraccion::class);
    }
}