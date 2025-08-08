<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Estatus extends Model
{
    //Declaración de variables
    public $timestamps = false;
    protected $table = 'estatus';
    protected $primaryKey = 'id_estatus';
    protected $fillable = [
        'nombre', 'descripcion'
    ];

    //Función para consultar los estados
    public function scopeEstatus($query){
        $resultado = $query
        ->select ('id_estatus','nombre', 'descripcion');
        return $resultado;

    }

    public function scopeEstatusRevision($query)
    {
        $resultado = $query
        ->select('id_estatusRevision', 'nombre', 'descripcion')
        ->from('estatusRevision');

        return $resultado;
    }

    //Función para consultar los puestos disponibles
    public function scopeConsultar($query){
        $resultado = $query
            -> select ('id_estatus', 'nombre')
            ->whereIn('estatus.id_estatus', [1, 2, 3, 5]);
           
        return $resultado;
    }
}
