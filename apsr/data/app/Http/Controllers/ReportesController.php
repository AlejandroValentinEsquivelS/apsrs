<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReportesController extends Controller
{
    //Función para devolver la vista de reportes de clientes
    public function reporteClientes(){
        return view('reportes.reporteClientes');
    }

    //Función para devolver la vista de reportes de empleados
    public function reporteEmpleados($id_empleado){
        $baseAPSR = config('constants.baseAPSR');
        $baseAPSRAPI = config('constants.baseAPRSAPI');

        $tareas = json_decode(file_get_contents($baseAPSRAPI . 'detalleTareasReporte/' . $id_empleado));


        return view('reportes.reporteEmpleados')->with([
        'id_empleado' => $id_empleado,
        'tareas' => $tareas
      ]);
;
    }

    //Función para devolver la vista de reportes de proyectos y sus tareas
    public function reporteProyectosTareas(){
        return view('reportes.reporteProyectosTareas');
    }

    //Función para devolver la vista de reportes de proyectos y sus detalles
    public function reporteProyectosDetalles(){
        return view('reportes.reporteProyectosDetalles');
    }

    //Función para devolver la vista de reportes de proyectos y sus utilidades
    public function reporteProyectosUtilidades(){
        return view('reportes.reporteProyectosUtilidades');
    }


}
