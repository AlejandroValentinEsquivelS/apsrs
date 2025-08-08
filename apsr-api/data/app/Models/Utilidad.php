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


class Utilidad extends Model
{
    public $timestamps = false;
    protected $table =  'utilidad';
    protected $primaryKey = 'id_utilidad';
    protected $fillable = [
        'costo_total', 'utilidad', 'id_proyecto'
    ];

 
    public function scopeDetalleUtilidad($query, $id_proyecto){
        $resultado = $query
            -> select ('id_utilidad', 'costo_total', 'utilidad', 'id_proyecto')
            -> where ( 'id_proyecto', '=', $id_proyecto);
        return $resultado;
    }


    public function scopeDetalleUtilidadProyecto($query){
        $resultado = $query
            -> select ('id_utilidad', 'costo_total', 'utilidad.utilidad', 'utilidad.id_proyecto','proyecto.nombre', 'proyecto.costo as ingreso')
            -> join('proyecto', 'proyecto.id_proyecto', '=', 'utilidad.id_proyecto');
        return $resultado;
    }

    // funcion para consultar los primeros 10 proyectos con utilidad
    public function scopeProyectosDiezProyectos ($query) {

        $resultado = $query
        -> select ('proyecto.id_proyecto',
        'proyecto.nombre',
        'utilidad.utilidad')
        ->join('proyecto', 'proyecto.id_proyecto', '=',"utilidad.id_proyecto")
        ->orderByDesc('utilidad')
        ->limit(10);

        return $resultado;
    }

 
}