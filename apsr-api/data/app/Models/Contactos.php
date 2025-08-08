<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contactos extends Model
{
    //Declaración de variables
    public $timestamps = false;
    protected $table =  'contactos_cliente';
    protected $primaryKey = 'id_contacto';
    protected $fillable = [
        'id_cliente', 'nombre', 'puesto', 'correo', 'telefono', 'activo', 'tel_oficina'
    ];

    //Función para consultar los contactos del cliente
    public function scopeContactos($query, $id_cliente){
        $resultado = $query
            -> select ('id_contacto', 'id_cliente', 'nombre', 'puesto', 'correo', 'telefono', 'activo', 'tel_oficina')
            -> where ('id_cliente', '=', $id_cliente);
           
        return $resultado;
    }

    //Función para consultar los contactos del cliente
    public function scopeConContacto($query, $id_contacto){
        $resultado = $query
            -> select ('id_contacto', 'id_cliente', 'nombre', 'puesto', 'correo', 'telefono', 'activo', 'tel_oficina')
            -> where ('id_contacto', '=', $id_contacto);
           
        return $resultado;
    }

    //Función para consultar los contactos del cliente
    public function scopeTodosContactos($query){
        $resultado = $query
            -> select ('id_contacto', 'id_cliente', 'nombre', 'puesto', 'correo', 'telefono', 'activo', 'tel_oficina');
           
        return $resultado;
    }

}
