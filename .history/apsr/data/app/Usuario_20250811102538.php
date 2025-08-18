<?php

namespace App;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use Notifiable;

    public $timestamps = false;
    protected $table =  'usuario';
    protected $primaryKey = 'id_usuario';
    protected $keyType = 'int';
    public $incrementing = true;

    protected $fillable = [
        'id_usuario', 'usuario', 'password', 'tipo_usuario', 'activo','url_imagen'
    ];
}
