<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\EstadoEnum;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class UsuarioRol extends Model
{
    use SoftDeletes;

    const CREATED_AT = 'au_fechacr';
    const UPDATED_AT = 'au_fechamd';
    const DELETED_AT = 'au_fechael';

    protected $connection = 'mysql';
    protected $table = 'ta_usuario_rol';
    protected $primaryKey = 'id_ur';
    protected $fillable = [
        'id_usuario',
        'id_rol',
        'estado_ur',
    ];

    protected $casts = [
        'estado_ur' => EstadoEnum::class,
    ];

    // Relación con el usuario
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario');
    }

    // Relación con el rol
    public function rol()
    {
        return $this->belongsTo(Rol::class, 'id_rol');
    }

    // Función auditar crud
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($usuarioRol) {
            $usuarioRol->au_usuariocr = Auth::id() ?? 1;
        });

        static::updating(function ($usuarioRol) {
            $usuarioRol->au_usuariomd = Auth::id() ?? 1;
        });

        static::deleting(function ($rolusuarioRol) {
            $rolusuarioRol->au_usuarioel = Auth::id() ?? 1;
            $rolusuarioRol->save();
        });
    }
}
