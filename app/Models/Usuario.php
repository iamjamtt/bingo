<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\EstadoEnum;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Usuario extends Authenticatable
{
    use SoftDeletes;

    const CREATED_AT = 'au_fechacr';
    const UPDATED_AT = 'au_fechamd';
    const DELETED_AT = 'au_fechael';

    protected $connection = 'mysql'; // Nombre de la conexión a la base de datos
    protected $table = 'ta_usuario';
    protected $primaryKey = 'id_usuario';
    protected $fillable = [
        'codigo_usuario',
        'nombrejuego_usuario',
        'id_persona',
        'nombre_usuario',
        'clave_usuario',
        'tipousuario_catalogo',
        'estado_usuario',
    ];

    protected $hidden = [
        'clave_usuario',
    ];

    protected $casts = [
        'estado_usuario' => EstadoEnum::class
    ];

    // Especifica el campo que Laravel usará para autenticación
    public function getAuthIdentifierName()
    {
        return 'id_usuario';
    }

    // Especifica el campo que Laravel usará para la autenticación de contraseña
    public function getAuthPassword()
    {
        return $this->clave_usuario;
    }

    public function persona()
    {
        return $this->belongsTo(Persona::class, 'id_persona');
    }

    public function tipoUsuario()
    {
        return $this->belongsTo(Catalogo::class, 'tipousuario_catalogo');
    }

    public function usuarioRoles()
    {
        return $this->hasMany(UsuarioRol::class, 'id_usuario');
    }

    // Función para buscar registros por coincidencia
    public function scopeBuscar($query, $buscar)
    {
        if (empty($buscar)) {
            return $query;
        }

        return $query->where(function ($q) use ($buscar) {
            $q->where('nombre_usuario', 'like', "%{$buscar}%")
                ->orWhereHas('persona', function ($subQuery) use ($buscar) {
                    $subQuery->where(function ($q2) use ($buscar) {
                        $q2->orWhere('numerodocumento_persona', 'LIKE', "%{$buscar}%")
                            ->orWhere('nombre_persona', 'LIKE', "%{$buscar}%")
                            ->orWhere('apellidopaterno_persona', 'LIKE', "%{$buscar}%")
                            ->orWhere('apellidomaterno_persona', 'LIKE', "%{$buscar}%")
                            ->orWhereRaw("CONCAT(COALESCE(nombre_persona, ''), ' ', COALESCE(apellidopaterno_persona, ''), ' ', COALESCE(apellidomaterno_persona, '')) LIKE ?", ["%{$buscar}%"]);
                    });
                });
        });
    }

    // Scope para filtrar por estado
    public function scopeEstado($query, $estado)
    {
        if ($estado == null) {
            return $query;
        }

        return $query->where('estado_usuario', $estado);
    }

    public function scopeTipoUsuario($query, $tipoUsuario)
    {
        if ($tipoUsuario == null) {
            return $query;
        }

        return $query->where('tipousuario_catalogo', $tipoUsuario);
    }

    // Scope para limitar la búsqueda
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

        static::creating(function ($usuario) {
            $usuario->au_usuariocr = Auth::id() ?? 1;
        });

        static::updating(function ($usuario) {
            $usuario->au_usuariomd = Auth::id() ?? 1;
        });

        static::deleting(function ($usuario) {
            $usuario->au_usuarioel = Auth::id() ?? 1;
            $usuario->save();
        });
    }
}
