<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nota extends Model
{
    use HasFactory;

    protected $fillable = [
        'queja_id',
        'user_id',
        'contenido',
    ];

    // Relación con Queja
    public function queja()
    {
        return $this->belongsTo(Queja::class);
    }

    // Relación con User (quién escribió)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}