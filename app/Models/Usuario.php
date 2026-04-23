<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class Usuario extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    // 1. Apuntamos explícitamente a la tabla
    protected $table = 'usuarios';

    // 2. Mapeamos los timestamps en español que creamos en DBeaver
    const CREATED_AT = 'creado_at';
    const UPDATED_AT = 'actualizado_at';
    const DELETED_AT = 'eliminado_at';

    // 3. Campos permitidos según nuestra normalización
    protected $fillable = [
        'rol_id',
        'nombre_usuario',
        'contrasena',
        'correo',
        'nombre',
        'apellido',
        'telefono',
        'foto_base64', // Para el login facial
    ];

    // 4. Ocultamos la contraseña por seguridad
    protected $hidden = [
        'contrasena',
    ];

    // 5. Función vital: Le dice a Laravel dónde buscar la contraseña
    public function getAuthPassword()
    {
        return $this->contrasena;
    }
}