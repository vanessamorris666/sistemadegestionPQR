<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Queja extends Model
{
    use HasFactory;

    protected $fillable = [
        'radicado',
        'ciudadano_id',
        'tipo_solicitud',
        'descripcion',
        'estado_actual',
        'inspector_id',
        'fecha_asignacion',
        'fecha_resolucion',
    ];

    // Relación con Ciudadano
    public function ciudadano()
    {
        return $this->belongsTo(Ciudadano::class);
    }

    // 👇 ESTA ES LA QUE FALTA: relación con Inspector
    public function inspector()
    {
        return $this->belongsTo(Inspector::class, 'inspector_id');
    }

    // Relación con Multas (1:1)
    public function multas()
    {
        return $this->hasMany(Multa::class);
    }

    // Relación con Historial de estados
    public function historialEstados()
    {
        return $this->hasMany(HistorialEstado::class);
    }

    // Relación con Notas
    public function notas()
    {
        return $this->hasMany(Nota::class);
    }
}