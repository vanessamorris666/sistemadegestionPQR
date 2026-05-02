<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistorialEstado extends Model
{
    use HasFactory;

    // No usamos timestamps automáticos porque ya tenemos created_at manual
    public $timestamps = false;

    protected $fillable = [
        'queja_id',
        'estado_anterior',
        'estado_nuevo',
        'user_id',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    // Relación con Queja
    public function queja()
    {
        return $this->belongsTo(Queja::class);
    }

    // Relación con User (quién hizo el cambio)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}