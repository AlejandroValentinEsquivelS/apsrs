<?php
/**
 * Created by PhpStorm.
 * User: ferna
 * Date: 19/12/2017
 * Time: 16:15
 */

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;


class Cliente extends Model
{
    public $timestamps = false;
    protected $table =  'cliente';
    protected $primaryKey = 'id_cliente';
    protected $fillable = [
        'nombre', 'razon_social', 'activo', 'pertenece'
    ];

    public function scopeClientes($query){
        $resultado = $query
            -> select ('id_cliente', 'nombre', 'razon_social', 'activo','pertenece');
           
        return $resultado;
    }

    public function scopeConsultarClienteEspecifico($query, $id_cliente){
        $resultado = $query
            -> select ('id_cliente', 'nombre', 'razon_social', 'activo', 'pertenece')
            -> where ( 'id_cliente', '=', $id_cliente);
        return $resultado;
    }

    public function scopeModificarClientes($query, $id_cliente){
        $resultado = $query
            -> select ('id_cliente', 'nombre', 'razon_social', 'pertenece')
            -> where ( 'id_cliente', '=', $id_cliente);
           
        return $resultado;
    }

}