<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Infraccion extends Model
{
    use HasFactory;
    protected $table = 'infracciones';

    protected $fillable = [
        'codigo',
        'descripcion',
        'monto_base',
    ];

    // Relación con Multas
    public function multas()
    {
        return $this->hasMany(Multa::class);
    }
}