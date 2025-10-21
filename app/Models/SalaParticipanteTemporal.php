<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;


class SalaParticipanteTemporal extends Model
{
    use SoftDeletes;

    const CREATED_AT = 'au_fechacr';
    const UPDATED_AT = 'au_fechamd';
    const DELETED_AT = 'au_fechael';

    protected $connection = 'mysql'; // Nombre de la conexión a la base de datos
    protected $table = 'ta_sala_participante_temporal';
    protected $primaryKey = 'id_sp';
    protected $fillable = [
        'rolparticipante_catalogo',
        'estadoparticipante_catalogo',
        'id_sala',
        'id_usuario'
    ];

    public function sala()
    {
        return $this->belongsTo(SalaTemporal::class, 'id_sala');
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario');
    }

    // Función para buscar registros por coincidencia
    public function scopeBuscar($query, $buscar)
    {
        if (empty($buscar)) {
            return $query;
        }

        return $query->where(function ($subQuery) use ($buscar) {
            $subQuery
                ->orWhere('rolparticipante_catalogo', 'LIKE', "%{$buscar}%")
                ->orWhere('estadoparticipante_catalogo', 'LIKE', "%{$buscar}%");
        });
    }

    public function scopeSala($query, $sala)
    {
        if ($sala == null) {
            return $query;
        }

        return $query->where('id_sala', $sala);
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

        static::creating(function ($salaParticipante) {
            $salaParticipante->au_usuariocr = Auth::id() ?? 1;
        });

        static::updating(function ($salaParticipante) {
            $salaParticipante->au_usuariomd = Auth::id() ?? 1;
        });

        static::deleting(function ($salaParticipante) {
            $salaParticipante->au_usuarioel = Auth::id() ?? 1;
            $salaParticipante->save();
        });
    }
}
