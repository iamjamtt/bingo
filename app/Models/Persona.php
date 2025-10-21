<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\EstadoEnum;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class Persona extends Model
{
    use SoftDeletes;

    const CREATED_AT = 'au_fechacr';
    const UPDATED_AT = 'au_fechamd';
    const DELETED_AT = 'au_fechael';

    protected $connection = 'mysql'; // Nombre de la conexión a la base de datos
    protected $table = 'ta_persona';
    protected $primaryKey = 'id_persona';
    protected $fillable = [
        'tipodocumento_catalogo',
        'numerodocumento_persona',
        'nombre_persona',
        'apellidopaterno_persona',
        'apellidomaterno_persona',
        'celular_persona',
        'correo_persona',
        'estado_persona',
    ];

    protected $casts = [
        'estado_persona' => EstadoEnum::class
    ];

    public function usuarios()
    {
        return $this->hasMany(Usuario::class, 'id_persona');
    }

    // Función para buscar registros por coincidencia
    public function scopeBuscar($query, $buscar)
    {
        if (empty($buscar)) {
            return $query;
        }

        return $query->where(function ($subQuery) use ($buscar) {
            $subQuery
                ->orWhere('numerodocumento_persona', 'LIKE', "%{$buscar}%")
                ->orWhere('nombre_persona', 'LIKE', "%{$buscar}%")
                ->orWhere('apellidopaterno_persona', 'LIKE', "%{$buscar}%")
                ->orWhere('apellidomaterno_persona', 'LIKE', "%{$buscar}%")
                ->orWhereRaw("CONCAT(COALESCE(nombre_persona, ''), ' ', COALESCE(apellidopaterno_persona, ''), ' ', COALESCE(apellidomaterno_persona, '')) LIKE ?", ["%{$buscar}%"])
                ->orWhere('correo_persona', 'LIKE', "%{$buscar}%")
                ->orWhere('celular_persona', 'LIKE', "%{$buscar}%");
        });
    }

    public function scopeEstado($query, $estado)
    {
        if ($estado == null) {
            return $query;
        }

        return $query->where('estado_persona', $estado);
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

        static::creating(function ($persona) {
            $persona->au_usuariocr = Auth::id() ?? 1;
        });

        static::updating(function ($persona) {
            $persona->au_usuariomd = Auth::id() ?? 1;
        });

        static::deleting(function ($persona) {
            $persona->au_usuarioel = Auth::id() ?? 1;
            $persona->save();
        });
    }
}
