<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class SalaTemporal extends Model
{
    use SoftDeletes;

    const CREATED_AT = 'au_fechacr';
    const UPDATED_AT = 'au_fechamd';
    const DELETED_AT = 'au_fechael';

    protected $connection = 'mysql'; // Nombre de la conexión a la base de datos
    protected $table = 'ta_sala_temporal';
    protected $primaryKey = 'id_sala';
    protected $fillable = [
        'codigo_sala',
        'nombre_sala',
        'id_usuario_host',
        'rondas_sala',
        'tipoganador_catalogo',
        'montoganador_sala',
        'montocomision_sala',
        'cantidadparticipantes_sala',
        'estadosala_catalogo'
    ];

    public function participantes()
    {
        return $this->hasMany(SalaParticipanteTemporal::class, 'id_sala');
    }

    // Función para buscar registros por coincidencia
    public function scopeBuscar($query, $buscar)
    {
        if (empty($buscar)) {
            return $query;
        }

        return $query->where(function ($subQuery) use ($buscar) {
            $subQuery
                ->orWhere('codigo_sala', 'LIKE', "%{$buscar}%")
                ->orWhere('nombre_sala', 'LIKE', "%{$buscar}%");
        });
    }

    public function scopeEstado($query, $estado)
    {
        if ($estado == null) {
            return $query;
        }

        return $query->where('estadosala_catalogo', $estado);
    }

    public function scopeLimite($query, $limite)
    {
        if ($limite == null) {
            return $query;
        }

        return $query->limit($limite);
    }

    // Función auditar crud
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($sala) {
            $sala->au_usuariocr = Auth::id() ?? 1;
        });

        static::updating(function ($sala) {
            $sala->au_usuariomd = Auth::id() ?? 1;
        });

        static::deleting(function ($sala) {
            $sala->au_usuarioel = Auth::id() ?? 1;
            $sala->save();
        });
    }
}
