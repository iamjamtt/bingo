<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\EstadoEnum;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class Rol extends Model
{
    use SoftDeletes;

    const CREATED_AT = 'au_fechacr';
    const UPDATED_AT = 'au_fechamd';
    const DELETED_AT = 'au_fechael';

    protected $connection = 'mysql';
    protected $table = 'ta_rol';
    protected $primaryKey = 'id_rol';
    protected $fillable = [
        'nombre_rol',
        'estado_rol',
    ];

    protected $casts = [
        'estado_rol' => EstadoEnum::class,
    ];

    public function usuarioRoles()
    {
        return $this->hasMany(UsuarioRol::class, 'id_rol');
    }

    // Función para buscar por nombre de rol
    public function scopeBuscar($query, $buscar)
    {
        return $query->where('nombre_rol', 'like', "%{$buscar}%");
    }

    // Función para filtrar por estado de rol
    public function scopeEstado($query, $estado)
    {
        return $query->where('estado_rol', $estado);
    }

    // Función auditar crud
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($rol) {
            $rol->au_usuariocr = Auth::id() ?? 1;
        });

        static::updating(function ($rol) {
            $rol->au_usuariomd = Auth::id() ?? 1;
        });

        static::deleting(function ($rol) {
            $rol->au_usuarioel = Auth::id() ?? 1;
            $rol->save();
        });
    }
}
