<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatusRevision extends Model
{
    //Declaración de variables
    public $timestamps = false;
    protected $table =  'estatusrevision';
    protected $primaryKey = 'id_estatusRevision';
    protected $fillable = [
        'id_estatusRevision', 'nombre'
    ];

    //Función para consultar los puestos disponibles
    public function scopeConsultar($query){
        $resultado = $query
            -> select ('id_estatusRevision', 'nombre')
            ->whereIn('estatusrevision.id_estatusRevision', [5, 1, 2, 6]);
           
        return $resultado;
    }
}