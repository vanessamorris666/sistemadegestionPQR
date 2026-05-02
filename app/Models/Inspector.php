<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inspector extends Model
{
    use HasFactory;

    /**
     * La tabla asociada al modelo.
     * @var string
     */
    protected $table = 'inspectores';

    protected $fillable = [
        'user_id',
        'disponible',
    ];

    protected $casts = [
        'disponible' => 'boolean',
    ];

    // Relación inversa con User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relación con quejas (1:N)
    public function quejas()
    {
        return $this->hasMany(Queja::class);
    }

    public static function asignarInspectorDisponible()
    {
        // Obtener inspectores con menos de 5 quejas en estado "recibida" o "en_proceso"
        $inspectores = self::withCount(['quejas' => function ($query) {
            $query->whereIn('estado_actual', ['recibida', 'en_proceso']);
        }])
            ->where('disponible', true)
            ->having('quejas_count', '<', 5)
            ->orderBy('quejas_count')
            ->get();

        if ($inspectores->isEmpty()) {
            return null;  // No hay inspectores disponibles
        }

        return $inspectores->first();
    }
}
