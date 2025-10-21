<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use App\Enums\EstadoEnum;

class Catalogo extends Model
{
    use SoftDeletes;

    const CREATED_AT = 'au_fechacr';
    const UPDATED_AT = 'au_fechamd';
    const DELETED_AT = 'au_fechael';

    protected $connection = 'mysql'; // Nombre de la conexión a la base de datos
    protected $table = 'ta_catalogo';
    protected $primaryKey = 'id_catalogo';
    protected $fillable = [
        'id_tabla',
        'descripcion_catalogo',
        'abreviatura_catalogo',
        'estado_catalogo',
    ];

    protected $casts = [
        'estado_catalogo' => EstadoEnum::class
    ];

    // Relación de padre
    public function padre()
    {
        return $this->belongsTo(Catalogo::class, 'id_tabla');
    }

    // Relación de hijos
    public function hijos()
    {
        return $this->hasMany(Catalogo::class, 'id_tabla')->where('estado_catalogo', EstadoEnum::HABILITADO);
    }

    // Scope para filtrar por estado
    public function scopeEstado($query, $estado)
    {
        if ($estado == null) {
            return $query;
        }

        return $query->where('estado_catalogo', $estado);
    }

    // Función auditar crud
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($catalogo) {
            $catalogo->au_usuariocr = Auth::id() ?? 1;
        });

        static::updating(function ($catalogo) {
            $catalogo->au_usuariomd = Auth::id() ?? 1;
        });

        static::deleting(function ($catalogo) {
            $catalogo->au_usuarioel = Auth::id() ?? 1;
            $catalogo->save();
        });
    }
}
