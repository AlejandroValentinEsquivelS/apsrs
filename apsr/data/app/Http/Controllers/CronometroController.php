<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;
use App\HTTP\Requests;
use Illuminate\Support\Facades\Auth;


class CronometroController extends BaseController
{


 public function mostrarCronometro($id_filtro)
    {

    $baseAPSRAPI = config('constants.baseAPRSAPI');
     
     $idUsuario = auth()->id();

     // consultar estados de las tareas por revisar
     $status = json_decode(file_get_contents($baseAPSRAPI . 'estatus/consultar'));

     $clientes = json_decode(file_get_contents($baseAPSRAPI . 'detalleTareas/' . $idUsuario . '/' . $id_filtro));

     return view('cronometro.cronometro')->with([
        'idUsuario' => $idUsuario,
        'statusTarea' => $status,
        'id_filtro' => $id_filtro,
        'clientes' => $clientes
      ]);
     
    
    }

public function guardarTiempos($idTarea)
{
$baseAPSRAPI = config('constants.baseAPRSAPI');
setlocale(LC_ALL,"es_ES");
date_default_timezone_set('America/Mexico_City');
$fecha_ini = date("d-m-Y_H:i:s"); 



$datetime1 = date_create($fecha_ini);

$idUsuario = auth()->id();
$idEmpleado = json_decode(file_get_contents($baseAPSRAPI.'consultarEmeplado/'.$idUsuario));    

$empleado = ($idEmpleado[0]->id_empleado);

//se manda un uno por que se cambio el estatus de la tarea a en proceso
file_get_contents($baseAPSRAPI."modificarEstatusTarea/".$idTarea."/1");



            

$mensaje=file_get_contents($baseAPSRAPI."guardarHoraInicio/".$fecha_ini."/".$idTarea."/".$empleado."");



echo json_encode(array(
		'mensaje' => $mensaje,
		'tipo' => 1
		));
   
}


public function ActualizarTiempos($idTarea,$accion)
{
$baseAPSRAPI = config('constants.baseAPRSAPI');    
setlocale(LC_ALL,"es_ES");
date_default_timezone_set('America/Mexico_City');
$fecha_ini = date("d-m-Y_H:i:s"); 



$datetime1 = date_create($fecha_ini);


$ultimoRegistroTarea=json_decode(file_get_contents($baseAPSRAPI."ultimoRegistroTarea/".$idTarea.""));


setlocale(LC_ALL,"es_ES");
date_default_timezone_set('America/Mexico_City');
$fecha_fin = date("d-m-Y_H:i:s");

$fecha_inicio=$ultimoRegistroTarea[0]->fecha_ini;
$id_detalleTarea=$ultimoRegistroTarea[0]->id_detalle_proyecto;


$fecha_iniSin_=str_replace("_"," ",$fecha_inicio);
$fecha_finSin_=str_replace("_"," ",$fecha_fin);


$datetime1 = date_create($fecha_iniSin_);
$datetime2 = date_create($fecha_finSin_);
$interval = date_diff($datetime1, $datetime2);

$diferencia = $interval->format("%h-Horas-%i-Minutos-%s-segundos");

//2 es para pausar y 3 para finalizar

if($accion == "finalizar"){
file_get_contents($baseAPSRAPI."modificarEstatusTarea/".$idTarea."/3");
$mensaje = file_get_contents($baseAPSRAPI."actualizacionHoraFin/".$fecha_fin."/".$id_detalleTarea."/".$diferencia."");


		$idProyecto = json_decode(file_get_contents($baseAPSRAPI.'consultarProyectoTareea/'.$idTarea));			
		$idProyectoTarea = $idProyecto[0]->id_proyecto;
 
        
        $utilidad = json_decode(file_get_contents($baseAPSRAPI.'detalleUtilidad/'.$idProyectoTarea));


        $ingresoProyecto=0;
            $sumah=0;
            $sumam=0;
            $sumas=0;



            $id[]="";
            $idpuente=0;

            $cont=1;


           foreach ($utilidad as $key ) {

                	$tiempo = $key->tiempo;
                	 $tiempoSin_=str_replace("-"," ",$tiempo);

                     $cadena = explode("-", $tiempo);
                     if(isset($cadena[0]) && isset($cadena[2]) && isset($cadena[4])){
                     $horas = $cadena[0] ;
                     $min = $cadena[2] ;
                     $seg = $cadena[4] ;

                     $sumah = $sumah +$horas;
                     $sumam = $sumam +$min;
                     $sumas = $sumas +$seg;


                     //$sumah = 100;
                     //$sumam = 210;   
                     //$sumas = 20;
                        $ingresoProyecto = $key->costo;
                        

                        $id[]=$key->id_empleado;

                         
                     }else{
                        continue;
                    }
            
                
                        
               
                $cont++;
            } 


 
                     if($sumas >= 60 ){
                        $division = $sumas / 60;
                        $divEntera = floor($division);
                        $residuo = $sumas % 60;

                        $sumas = $residuo;
                        $sumam = $sumam+$divEntera; 
                     }if($sumam >= 60){
                        $divisionm = $sumam / 60;
                        $divEnteram = floor($divisionm);
                        $residuom = $sumam % 60;

                        $sumam = $residuom;
                        $sumah = $sumah+$divEnteram;

                     }


        $contador=1;             	
        $unico = array_unique($id);

        $longitud = count($unico);
        $costoTotalAcumulado=0;
       
       foreach ($unico as $key ) {


            $sumahe=0;
            $sumame=0;
            $sumase=0;
            $horastotales=0;
            $horastotalesm=0;
            $horastotales=0;
            $costoTotal=0;
            $utilidadPerdida=0;
            $horastotalestruncar=0;
            $costoPorhora=0;
           

            $idUnico = (int) $key ;

            if($idUnico != 0 ){    
            $utilidadEmpleado = json_decode(file_get_contents($baseAPSRAPI.'detalleUtilidadEmpleado/'.$idProyectoTarea.'/'.$idUnico));



        foreach ($utilidadEmpleado as $key ) {
                    $tiempo = $key->tiempo;
                $tiempoSin_=str_replace("-"," ",$tiempo);

                     $cadena = explode("-", $tiempo);
                     if(isset($cadena[0]) && isset($cadena[2]) && isset($cadena[4])){
                     $horas = $cadena[0] ;
                     $min = $cadena[2] ;
                     $seg = $cadena[4] ;

                     $sumahe = $sumahe +$horas;
                     $sumame = $sumame +$min;
                     $sumase = $sumase +$seg;

                     //$sumahe = 100;
                     //$sumame = 210;   
                     //$sumase = 20;

                       if($sumase >= 60 ){
                        $division = $sumase / 60;
                        $divEntera = floor($division);
                        $residuo = $sumase % 60;

                        $sumase = $residuo;
                        $sumame = $sumame+$divEntera; 
                     }if($sumame >= 60){
                        $divisionm = $sumame / 60;
                        $divEnteram = floor($divisionm);
                        $residuom = $sumame % 60;

                        $sumame = $residuom;
                        $sumahe = $sumahe+$divEnteram;
                        }


                        $horastotaless = ($sumase / 3600);
                        $horastotalesm = ($sumame / 60);

                        $horastotales = $sumahe + $horastotaless +$horastotalesm; 

                        $horastotalestruncar = round($horastotales, 2, PHP_ROUND_HALF_DOWN);


                        $costoPorhora = $key->costoHr;

                        $costoTotal = $costoPorhora * $horastotalestruncar;



                     }else{
                        continue;
                    }

                }

                $costoTotalAcumulado = $costoTotalAcumulado + $costoTotal;

                $utilidadPerdida= $ingresoProyecto - $costoTotalAcumulado;


                 $contador++;

       } 

    }

$utilidadProyecto = json_decode(file_get_contents($baseAPSRAPI.'consultarUtilidadProyecto/'.$idProyectoTarea));




                            if(empty($utilidadProyecto) ){

                                if(empty($utilidadPerdida)){

                                }else{

                                    $utilidadProyecto = json_decode(file_get_contents($baseAPSRAPI.'insertarUtilidadProyecto/'.$idProyectoTarea.'/'.$costoTotalAcumulado . '/' .$utilidadPerdida));

                                }

                            }else{
                            
                                $idUtilidad = $utilidadProyecto[0]->id_utilidad;

                                $actualizarProyecto = json_decode(file_get_contents($baseAPSRAPI.'actualizarUtilidadProyecto/'.$idUtilidad.'/'.$costoTotalAcumulado . '/' .$utilidadPerdida));                                
                                }


//$mensaje1 = "horas Totales" . $horastotales . "horas totakes truncadas" . $horastotalestruncar . "COSTO POR HORA " . $costoPorhora . " COSTO TOTAL " . $costoTotal;

echo json_encode(array(
		'mensaje' => $mensaje,
		'tipo' => 1
		));	

}else if($accion == "pausar"){
file_get_contents($baseAPSRAPI."modificarEstatusTarea/".$idTarea."/2");
$mensaje = file_get_contents($baseAPSRAPI."actualizacionHoraFin/".$fecha_fin."/".$id_detalleTarea."/".$diferencia."");



		$idProyecto = json_decode(file_get_contents($baseAPSRAPI.'consultarProyectoTareea/'.$idTarea));			
		$idProyectoTarea = $idProyecto[0]->id_proyecto;
 
        
        $utilidad = json_decode(file_get_contents($baseAPSRAPI.'detalleUtilidad/'.$idProyectoTarea));


        $ingresoProyecto=0;
            $sumah=0;
            $sumam=0;
            $sumas=0;



            $id[]="";
            $idpuente=0;

            $cont=1;


           foreach ($utilidad as $key ) {

                	$tiempo = $key->tiempo;
                	 $tiempoSin_=str_replace("-"," ",$tiempo);

                     $cadena = explode("-", $tiempo);
                     if(isset($cadena[0]) && isset($cadena[2]) && isset($cadena[4])){
                     $horas = $cadena[0] ;
                     $min = $cadena[2] ;
                     $seg = $cadena[4] ;

                     $sumah = $sumah +$horas;
                     $sumam = $sumam +$min;
                     $sumas = $sumas +$seg;


                     //$sumah = 100;
                     //$sumam = 210;   
                     //$sumas = 20;
                        $ingresoProyecto = $key->costo;
                        

                        $id[]=$key->id_empleado;

                         
                     }else{
                        continue;
                    }
            
                
                        
               
                $cont++;
            } 


 
                     if($sumas >= 60 ){
                        $division = $sumas / 60;
                        $divEntera = floor($division);
                        $residuo = $sumas % 60;

                        $sumas = $residuo;
                        $sumam = $sumam+$divEntera; 
                     }if($sumam >= 60){
                        $divisionm = $sumam / 60;
                        $divEnteram = floor($divisionm);
                        $residuom = $sumam % 60;

                        $sumam = $residuom;
                        $sumah = $sumah+$divEnteram;

                     }


        $contador=1;             	
        $unico = array_unique($id);

        $longitud = count($unico);
        $costoTotalAcumulado=0;
       
       foreach ($unico as $key ) {


            $sumahe=0;
            $sumame=0;
            $sumase=0;
            $horastotales=0;
            $horastotalesm=0;
            $horastotales=0;
            $costoTotal=0;
            $utilidadPerdida=0;
            $horastotalestruncar=0;
            $costoPorhora=0;
           

            $idUnico = (int) $key ;

            if($idUnico != 0 ){    
            $utilidadEmpleado = json_decode(file_get_contents($baseAPSRAPI.'detalleUtilidadEmpleado/'.$idProyectoTarea.'/'.$idUnico));



        foreach ($utilidadEmpleado as $key ) {
                    $tiempo = $key->tiempo;
                $tiempoSin_=str_replace("-"," ",$tiempo);

                     $cadena = explode("-", $tiempo);
                     if(isset($cadena[0]) && isset($cadena[2]) && isset($cadena[4])){
                     $horas = $cadena[0] ;
                     $min = $cadena[2] ;
                     $seg = $cadena[4] ;

                     $sumahe = $sumahe +$horas;
                     $sumame = $sumame +$min;
                     $sumase = $sumase +$seg;

                     //$sumahe = 100;
                     //$sumame = 210;   
                     //$sumase = 20;

                       if($sumase >= 60 ){
                        $division = $sumase / 60;
                        $divEntera = floor($division);
                        $residuo = $sumase % 60;

                        $sumase = $residuo;
                        $sumame = $sumame+$divEntera; 
                     }if($sumame >= 60){
                        $divisionm = $sumame / 60;
                        $divEnteram = floor($divisionm);
                        $residuom = $sumame % 60;

                        $sumame = $residuom;
                        $sumahe = $sumahe+$divEnteram;
                        }


                        $horastotaless = ($sumase / 3600);
                        $horastotalesm = ($sumame / 60);

                        $horastotales = $sumahe + $horastotaless +$horastotalesm; 

                        $horastotalestruncar = round($horastotales, 2, PHP_ROUND_HALF_DOWN);


                        $costoPorhora = $key->costoHr;

                        $costoTotal = $costoPorhora * $horastotalestruncar;



                     }else{
                        continue;
                    }

                }

                $costoTotalAcumulado = $costoTotalAcumulado + $costoTotal;

                $utilidadPerdida= $ingresoProyecto - $costoTotalAcumulado;


                 $contador++;

       } 

    }

$utilidadProyecto = json_decode(file_get_contents($baseAPSRAPI.'consultarUtilidadProyecto/'.$idProyectoTarea));




                            if(empty($utilidadProyecto) ){

                                if(empty($utilidadPerdida)){

                                }else{

                                    $utilidadProyecto = json_decode(file_get_contents($baseAPSRAPI.'insertarUtilidadProyecto/'.$idProyectoTarea.'/'.$costoTotalAcumulado . '/' .$utilidadPerdida));

                                }

                            }else{
                            
                                $idUtilidad = $utilidadProyecto[0]->id_utilidad;

                                $actualizarProyecto = json_decode(file_get_contents($baseAPSRAPI.'actualizarUtilidadProyecto/'.$idUtilidad.'/'.$costoTotalAcumulado . '/' .$utilidadPerdida));                                
                                }


//$mensaje1 = "horas Totales" . $horastotales . "horas totakes truncadas" . $horastotalestruncar . "COSTO POR HORA " . $costoPorhora . " COSTO TOTAL " . $costoTotal;

echo json_encode(array(
		'mensaje' => $mensaje,
		'tipo' => 1
		));	
}
//$mensaje = "sumah" . $sumah . "sumam ". $sumam . "sumas " . $sumas . " horas totakles " . $horastotalestruncar . " Costo Total ". $costoTotal ." costoTotalAcumulado " . $costoTotalAcumulado . "utilidad " . $utilidadPerdida . "unico " . $unico[1];


//$mensaje = "prueba" . $idTarea . "sumah" . $sumah . "sumam ". $sumam . "sumas " . $sumas . "idUnico " .$idUnico ;


}

    public function mostrarDetalleTarea($idTarea)
    {

    	return view('cronometro.detalleTareaEmpleado', compact('idTarea'));

   
	}

	   public function tareasRevisar($id_filtro)
    {
        $baseAPSR = config('constants.baseAPSR');
        $baseAPSRAPI = config('constants.baseAPRSAPI');

        $idUsuario = auth()->id();

        $idLiderProyecto = json_decode(file_get_contents($baseAPSRAPI . 'consultarEmeplado/' . $idUsuario));


        $idLider = ($idLiderProyecto[0]->id_empleado);

        $clientes = json_decode(file_get_contents($baseAPSRAPI . 'detalleTareasTerminadas/' . $idLider . "/" . $id_filtro));

        // consultar estados de las tareas por revisar
        $statusRevision = json_decode(file_get_contents($baseAPSRAPI . 'estatus/revision/consultar'));
        
        
	return view('cronometro.revisarTarea')->with([
        'idUsuario' => $idUsuario,
        'clientes' => $clientes,
        'statusRevision' => $statusRevision,
        'id_filtro' => $id_filtro
      ]);    
   
	}
public function guardarTiemposRevision($idTarea)
{

$baseAPSRAPI = config('constants.baseAPRSAPI');
setlocale(LC_ALL,"es_ES");
date_default_timezone_set('America/Mexico_City');
$fecha_ini = date("d-m-Y_H:i:s"); 





$datetime1 = date_create($fecha_ini);

//se manda un uno por que se cambio el estatus de la tarea a en proceso
file_get_contents($baseAPSRAPI."modificarEstatusTareaRevision/".$idTarea."/1");
$idUsuario = auth()->id();
$id_Empleado = json_decode(file_get_contents($baseAPSRAPI.'consultarEmeplado/'.$idUsuario));
$idEmpleado = ($id_Empleado[0]->id_empleado);
$mensaje=file_get_contents($baseAPSRAPI."guardarHoraInicio/".$fecha_ini."/".$idTarea."/".$idEmpleado."");




echo json_encode(array(
		'mensaje' => $mensaje,
		'tipo' => 1
		));
   
}

public function ActualizarTiemposRevision($idTarea,$accion)
{

$baseAPSRAPI = config('constants.baseAPRSAPI');    
setlocale(LC_ALL,"es_ES");
date_default_timezone_set('America/Mexico_City');
$fecha_ini = date("d-m-Y_H:i:s"); 



$datetime1 = date_create($fecha_ini);


$ultimoRegistroTarea=json_decode(file_get_contents($baseAPSRAPI."ultimoRegistroTarea/".$idTarea.""));


setlocale(LC_ALL,"es_ES");
date_default_timezone_set('America/Mexico_City');
$fecha_fin = date("d-m-Y_H:i:s");

$fecha_inicio=$ultimoRegistroTarea[0]->fecha_ini;
$id_detalleTarea=$ultimoRegistroTarea[0]->id_detalle_proyecto;


$fecha_iniSin_=str_replace("_"," ",$fecha_inicio);
$fecha_finSin_=str_replace("_"," ",$fecha_fin);


$datetime1 = date_create($fecha_iniSin_);
$datetime2 = date_create($fecha_finSin_);
$interval = date_diff($datetime1, $datetime2);

$diferencia = $interval->format("%h-Horas-%i-Minutos-%s-segundos");

//2 es para pausar y 3 para finalizar

if($accion == "finalizar"){
file_get_contents($baseAPSRAPI."modificarEstatusTareaRevision/".$idTarea."/6");

$mensaje = file_get_contents($baseAPSRAPI."actualizacionHoraFin/".$fecha_fin."/".$id_detalleTarea."/".$diferencia."");

$idProyecto = json_decode(file_get_contents($baseAPSRAPI.'consultarProyectoTareea/'.$idTarea));			
		$idProyectoTarea = $idProyecto[0]->id_proyecto;
 
        
        $utilidad = json_decode(file_get_contents($baseAPSRAPI.'detalleUtilidad/'.$idProyectoTarea));


        $ingresoProyecto=0;
            $sumah=0;
            $sumam=0;
            $sumas=0;



            $id[]="";
            $idpuente=0;

            $cont=1;


           foreach ($utilidad as $key ) {

                	$tiempo = $key->tiempo;
                	 $tiempoSin_=str_replace("-"," ",$tiempo);

                     $cadena = explode("-", $tiempo);
                     if(isset($cadena[0]) && isset($cadena[2]) && isset($cadena[4])){
                     $horas = $cadena[0] ;
                     $min = $cadena[2] ;
                     $seg = $cadena[4] ;

                     $sumah = $sumah +$horas;
                     $sumam = $sumam +$min;
                     $sumas = $sumas +$seg;


                     //$sumah = 100;
                     //$sumam = 210;   
                     //$sumas = 20;
                        $ingresoProyecto = $key->costo;
                        

                        $id[]=$key->id_empleado;

                         
                     }else{
                        continue;
                    }
            
                
                        
               
                $cont++;
            } 


 
                     if($sumas >= 60 ){
                        $division = $sumas / 60;
                        $divEntera = floor($division);
                        $residuo = $sumas % 60;

                        $sumas = $residuo;
                        $sumam = $sumam+$divEntera; 
                     }if($sumam >= 60){
                        $divisionm = $sumam / 60;
                        $divEnteram = floor($divisionm);
                        $residuom = $sumam % 60;

                        $sumam = $residuom;
                        $sumah = $sumah+$divEnteram;

                     }


        $contador=1;             	
        $unico = array_unique($id);

        $longitud = count($unico);
        $costoTotalAcumulado=0;
       
       foreach ($unico as $key ) {


            $sumahe=0;
            $sumame=0;
            $sumase=0;
            $horastotales=0;
            $horastotalesm=0;
            $horastotales=0;
            $costoTotal=0;
            $utilidadPerdida=0;
            $horastotalestruncar=0;
            $costoPorhora=0;
           

            $idUnico = (int) $key ;

            if($idUnico != 0 ){    
            $utilidadEmpleado = json_decode(file_get_contents($baseAPSRAPI.'detalleUtilidadEmpleado/'.$idProyectoTarea.'/'.$idUnico));



        foreach ($utilidadEmpleado as $key ) {
                    $tiempo = $key->tiempo;
                $tiempoSin_=str_replace("-"," ",$tiempo);

                     $cadena = explode("-", $tiempo);
                     if(isset($cadena[0]) && isset($cadena[2]) && isset($cadena[4])){
                     $horas = $cadena[0] ;
                     $min = $cadena[2] ;
                     $seg = $cadena[4] ;

                     $sumahe = $sumahe +$horas;
                     $sumame = $sumame +$min;
                     $sumase = $sumase +$seg;

                     //$sumahe = 100;
                     //$sumame = 210;   
                     //$sumase = 20;

                       if($sumase >= 60 ){
                        $division = $sumase / 60;
                        $divEntera = floor($division);
                        $residuo = $sumase % 60;

                        $sumase = $residuo;
                        $sumame = $sumame+$divEntera; 
                     }if($sumame >= 60){
                        $divisionm = $sumame / 60;
                        $divEnteram = floor($divisionm);
                        $residuom = $sumame % 60;

                        $sumame = $residuom;
                        $sumahe = $sumahe+$divEnteram;
                        }


                        $horastotaless = ($sumase / 3600);
                        $horastotalesm = ($sumame / 60);

                        $horastotales = $sumahe + $horastotaless +$horastotalesm; 

                        $horastotalestruncar = round($horastotales, 2, PHP_ROUND_HALF_DOWN);


                        $costoPorhora = $key->costoHr;

                        $costoTotal = $costoPorhora * $horastotalestruncar;



                     }else{
                        continue;
                    }

                }

                $costoTotalAcumulado = $costoTotalAcumulado + $costoTotal;


                $utilidadPerdida= $ingresoProyecto - $costoTotalAcumulado;


                 $contador++;

       } 

    }

$utilidadProyecto = json_decode(file_get_contents($baseAPSRAPI.'consultarUtilidadProyecto/'.$idProyectoTarea));




                            if(empty($utilidadProyecto) ){

                                if(empty($utilidadPerdida)){

                                }else{

                                    $utilidadProyecto = json_decode(file_get_contents($baseAPSRAPI.'insertarUtilidadProyecto/'.$idProyectoTarea.'/'.$costoTotalAcumulado . '/' .$utilidadPerdida));

                                }

                            }else{
                            
                                $idUtilidad = $utilidadProyecto[0]->id_utilidad;

                                $actualizarProyecto = json_decode(file_get_contents($baseAPSRAPI.'actualizarUtilidadProyecto/'.$idUtilidad.'/'.$costoTotalAcumulado . '/' .$utilidadPerdida));                                
                                }


//$mensaje1 = "horas Totales" . $horastotales . "horas totakes truncadas" . $horastotalestruncar . "COSTO POR HORA " . $costoPorhora . " COSTO TOTAL " . $costoTotal;



echo json_encode(array(
		'mensaje' => "Se ha finalizado correctamente la tarea",
		'tipo' => 2
		));
}else if($accion == "pausar"){
file_get_contents($baseAPSRAPI."modificarEstatusTareaRevision/".$idTarea."/2");
$mensaje = file_get_contents($baseAPSRAPI."actualizacionHoraFin/".$fecha_fin."/".$id_detalleTarea."/".$diferencia."");


$idProyecto = json_decode(file_get_contents($baseAPSRAPI.'consultarProyectoTareea/'.$idTarea));			
		$idProyectoTarea = $idProyecto[0]->id_proyecto;
 
        
        $utilidad = json_decode(file_get_contents($baseAPSRAPI.'detalleUtilidad/'.$idProyectoTarea));


        $ingresoProyecto=0;
            $sumah=0;
            $sumam=0;
            $sumas=0;



            $id[]="";
            $idpuente=0;

            $cont=1;


           foreach ($utilidad as $key ) {

                	$tiempo = $key->tiempo;
                	 $tiempoSin_=str_replace("-"," ",$tiempo);

                     $cadena = explode("-", $tiempo);
                     if(isset($cadena[0]) && isset($cadena[2]) && isset($cadena[4])){
                     $horas = $cadena[0] ;
                     $min = $cadena[2] ;
                     $seg = $cadena[4] ;

                     $sumah = $sumah +$horas;
                     $sumam = $sumam +$min;
                     $sumas = $sumas +$seg;


                     //$sumah = 100;
                     //$sumam = 210;   
                     //$sumas = 20;
                        $ingresoProyecto = $key->costo;
                        

                        $id[]=$key->id_empleado;

                         
                     }else{
                        continue;
                    }
            
                
                        
               
                $cont++;
            } 


 
                     if($sumas >= 60 ){
                        $division = $sumas / 60;
                        $divEntera = floor($division);
                        $residuo = $sumas % 60;

                        $sumas = $residuo;
                        $sumam = $sumam+$divEntera; 
                     }if($sumam >= 60){
                        $divisionm = $sumam / 60;
                        $divEnteram = floor($divisionm);
                        $residuom = $sumam % 60;

                        $sumam = $residuom;
                        $sumah = $sumah+$divEnteram;

                     }


        $contador=1;             	
        $unico = array_unique($id);

        $longitud = count($unico);
        $costoTotalAcumulado=0;
       
       foreach ($unico as $key ) {


            $sumahe=0;
            $sumame=0;
            $sumase=0;
            $horastotales=0;
            $horastotalesm=0;
            $horastotales=0;
            $costoTotal=0;
            $utilidadPerdida=0;
            $horastotalestruncar=0;
            $costoPorhora=0;
           

            $idUnico = (int) $key ;

            if($idUnico != 0 ){    
            $utilidadEmpleado = json_decode(file_get_contents($baseAPSRAPI.'detalleUtilidadEmpleado/'.$idProyectoTarea.'/'.$idUnico));



        foreach ($utilidadEmpleado as $key ) {
                    $tiempo = $key->tiempo;
                $tiempoSin_=str_replace("-"," ",$tiempo);

                     $cadena = explode("-", $tiempo);
                     if(isset($cadena[0]) && isset($cadena[2]) && isset($cadena[4])){
                     $horas = $cadena[0] ;
                     $min = $cadena[2] ;
                     $seg = $cadena[4] ;

                     $sumahe = $sumahe +$horas;
                     $sumame = $sumame +$min;
                     $sumase = $sumase +$seg;

                     //$sumahe = 100;
                     //$sumame = 210;   
                     //$sumase = 20;

                       if($sumase >= 60 ){
                        $division = $sumase / 60;
                        $divEntera = floor($division);
                        $residuo = $sumase % 60;

                        $sumase = $residuo;
                        $sumame = $sumame+$divEntera; 
                     }if($sumame >= 60){
                        $divisionm = $sumame / 60;
                        $divEnteram = floor($divisionm);
                        $residuom = $sumame % 60;

                        $sumame = $residuom;
                        $sumahe = $sumahe+$divEnteram;
                        }


                        $horastotaless = ($sumase / 3600);
                        $horastotalesm = ($sumame / 60);

                        $horastotales = $sumahe + $horastotaless +$horastotalesm; 

                        $horastotalestruncar = round($horastotales, 2, PHP_ROUND_HALF_DOWN);


                        $costoPorhora = $key->costoHr;

                        $costoTotal = $costoPorhora * $horastotalestruncar;



                     }else{
                        continue;
                    }

                }

                $costoTotalAcumulado = $costoTotalAcumulado + $costoTotal;

                $utilidadPerdida= $ingresoProyecto - $costoTotalAcumulado;


                 $contador++;

       } 

    }

$utilidadProyecto = json_decode(file_get_contents($baseAPSRAPI.'consultarUtilidadProyecto/'.$idProyectoTarea));




                            if(empty($utilidadProyecto) ){

                                if(empty($utilidadPerdida)){

                                }else{

                                    $utilidadProyecto = json_decode(file_get_contents($baseAPSRAPI.'insertarUtilidadProyecto/'.$idProyectoTarea.'/'.$costoTotalAcumulado . '/' .$utilidadPerdida));

                                }

                            }else{
                            
                                $idUtilidad = $utilidadProyecto[0]->id_utilidad;

                                $actualizarProyecto = json_decode(file_get_contents($baseAPSRAPI.'actualizarUtilidadProyecto/'.$idUtilidad.'/'.$costoTotalAcumulado . '/' .$utilidadPerdida));                                
                                }


//$mensaje1 = "horas Totales" . $horastotales . "horas totakes truncadas" . $horastotalestruncar . "COSTO POR HORA " . $costoPorhora . " COSTO TOTAL " . $costoTotal;
                                


echo json_encode(array(
		'mensaje' => $mensaje,
		'tipo' => 1
		));	
}

	
}

public function ActualizarTiemposSinRevision($idTarea,$accion)
{
$baseAPSRAPI = config('constants.baseAPRSAPI');
if($accion == "finalizar"){
file_get_contents($baseAPSRAPI."modificarEstatusTareaRevision/".$idTarea."/6");



echo json_encode(array(
		'mensaje' => "Se ha finalizado correctamente la tarea",
		'tipo' => 2
		));
}

if($accion == "regresar"){


file_get_contents($baseAPSRAPI."modificarEstatusTareaRevision/".$idTarea."/5");
file_get_contents($baseAPSRAPI."modificarEstatusTarea/".$idTarea."/5");


echo json_encode(array(
        'mensaje' => "Se ha enviado al empleado la tarea correctamente",
        'tipo' => 2
        ));
}
	
}


    public function mostrarDetalleUtilidad($idProyecto)
    {

    	return view('cronometro.detalleUtilidadProyecto', compact('idProyecto'));

   
	}


	    public function mostrarProyectoEstrella()
    {

    	return view('cronometro.proyectoEstrella');

   
	}




}
