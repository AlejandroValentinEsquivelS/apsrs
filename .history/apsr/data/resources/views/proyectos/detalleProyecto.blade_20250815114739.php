


@include('includes.header')
<?php

  $baseAPSR = config('constants.baseAPSR');
  $baseAPSRAPI = config('constants.baseAPRSAPI');
 

use SebastianBergmann\Environment\Console;

$consultarProyecto = (json_decode(file_get_contents($baseAPSRAPI."consultarProyecto/" . $id_proyecto)));
$consultarDetalleLider = (json_decode(file_get_contents($baseAPSRAPI."consultarDetalleProyecto/" . $id_proyecto . "/Lider")));
$consultarDetalleEmpleado = (json_decode(file_get_contents($baseAPSRAPI."consultarDetalleProyecto/" . $id_proyecto . "/Empleado")));
$consultarEmpleados = (json_decode(file_get_contents($baseAPSRAPI."empleados")));
$conEmpleados = (json_decode(file_get_contents($baseAPSRAPI."empleados")));
$consultarDetalleProyecto = (json_decode(file_get_contents($baseAPSRAPI."detalleProyecto/" . $id_proyecto)));
$valor = 0;
$valorLider = 0;
$i = 0;

foreach ($consultarEmpleados as $empleado) {
    foreach ($consultarDetalleProyecto as $detalle) {
        if ($empleado->id_empleado == $detalle->id_empleado) {
            unset($consultarEmpleados[$i]);
        }
    }
    $i += 1;
}

?>
@if(isset($mensaje))

<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{$mensaje}}
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>

@endif
<div class="row">
<input type="text" id="id_proyecto" name="id_proyecto" value="{{$id_proyecto}}" hidden>
    <div class=" col-md-6">
        <div class="Container">
        <h3>Nombre del proyecto <?php echo ($consultarProyecto[0]->nombre); ?></h3>
        <label>Descripción: <?php echo ($consultarProyecto[0]->descripcion); ?></label><br>
<!--vinculacion vista utilidad-->
             
        </div>



        <?php
        if ($consultarProyecto[0]->activo != 0) { ?>
            <div>
                <h5>Asignar líder de proyecto: aaa </h5>
                <?php
                if (count((array)$consultarDetalleLider) != 0) {
                    foreach ($consultarDetalleLider as $lider) {
                        if ($lider->activo != 0) { 
                            $valorLider +=1; ?>
                            <label><?php echo ($lider->nombre); ?> <?php echo ($lider->ap_paterno); ?> <?php echo ($lider->ap_materno); ?></label>&nbsp;&nbsp;<a id="<?php echo ($lider->id_detalle_proyecto); ?>" onclick="eliminarDetalleProyecto(this.id)"><i class="fa fa-minus-circle" style="font-size: 18px; color: red;"></i></a><br>
                        <?php } else { ?>
                            <label><?php echo ($lider->nombre); ?> <?php echo ($lider->ap_paterno); ?> <?php echo ($lider->ap_materno); ?></label>&nbsp;&nbsp;<a id="<?php echo ($lider->id_detalle_proyecto); ?>" onclick="eliminarDetalleProyecto(this.id)"><i class="fa fa-minus-circle" style="font-size: 18px; color: red;"></i></a></i><br>
                            <label style="color: red; font-size: 10px;">El empleado esta deshabilitado</label><br>
                            <?php }
                    }
                    if($valorLider==0){ ?>
                        <a title="Asignar Líder" type="button" class="btn btn-outline-info" data-toggle="modal" data-target="#agregarLider">+</a>
                        <?php } ?>
                <?php } else { ?>
                    <a title="Asignar Lider" type="button" class="btn btn-outline-info" data-toggle="modal" data-target="#agregarLider">+</a>
                <?php }
                ?>
            </div>
            <div>
                <h5>Asignar Empleado: </h5>
                <?php
                foreach ($consultarDetalleEmpleado as $info) {
                    if ($info->rol_empleado == "Empleado") {
                        if ($info->activo == 0) { ?>
                            <label><?php echo ($info->nombre); ?> <?php echo ($info->ap_paterno); ?> <?php echo ($info->ap_materno); ?></label> &nbsp;&nbsp;<a id="<?php echo ($info->id_detalle_proyecto); ?>" onclick="eliminarDetalleProyecto(this.id)"><i class="fa fa-minus-circle" style="font-size: 18px; color: red;"></i></a><br><label style="font-size: 10px; color: red;">Empleado deshabilitado</label><br>

                        <?php } else { ?>
                            <label><?php echo ($info->nombre); ?> <?php echo ($info->ap_paterno); ?> <?php echo ($info->ap_materno); ?></label>&nbsp;&nbsp;<a id="<?php echo ($info->id_detalle_proyecto); ?>" onclick="eliminarDetalleProyecto(this.id)"><i class="fa fa-minus-circle" style="font-size: 18px; color: red;"></i></a><br>
                <?php }
                    }
                } ?>
                <a title="Asignar Empleado" type="button" class="btn btn-outline-info" data-toggle="modal" data-target="#agregarEmpleado">+</a>
            </div>
        <?php } else { ?>
            <label style="color: red;">El cliente esta deshabilitado</label>
        <?php } ?>
    </div>


<div class="modal fade" id="agregarLider" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="agregarLiderTitle">Agregar Líder de Proyecto</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <form action="{{URL::to('/registrarDetalleProyecto')}}" class="needs-validation" name="frmTarget" id="frmTarget" method="post" enctype="multipart/form-data" novalidate>
                    {{csrf_field()}}

                    <div class="form-group">
                        <input type="hidden" class="form-control" id="rol_empleado" placeholder="Ingresa nombre del proyecto" name="rol_empleado" required value="Líder">
                    </div>
                    <div class="form-group">
                        <input type="hidden" class="form-control" id="id_proyecto" placeholder="Ingresa la descripción del proyecto" name="id_proyecto" required value="<?php echo ($id_proyecto); ?>">
                    </div>
                    <div class="form-group">
                        <label for="nombre">Nombre del empleado:</label>
                        <select id="id_empleado" name="id_empleado" class="form-control">
                            <?php
                            foreach ($conEmpleados as $combo) {
                                if ($combo->activo == 1) { ?>
                                    <option value="<?php echo ($combo->id_empleado); ?>"><?php echo ($combo->nombre); ?> <?php echo ($combo->ap_paterno); ?> <?php echo ($combo->ap_materno); ?></option>
                            <?php }
                            }
                            ?>
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" id="btnLider" class="btn btn-primary" onclick="modalLider();">Guardar</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="agregarEmpleado" tabindex="-1" role="dialog" aria-labelledby="exampleModalScrollableTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="agregarEmpleadoTitle">Agregar Empleado al Proyecto</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{URL::to('/registrarDetalleProyecto')}}" class="needs-validation" name="frmTarget" id="frmTarget" method="post" enctype="multipart/form-data" novalidate>
                    {{csrf_field()}}

                    <div class="form-group">
                        <input type="hidden" class="form-control" id="rol_empleado" placeholder="Ingresa nombre del proyecto" name="rol_empleado" required value="Empleado">
                    </div>
                    <div class="form-group">
                        <input type="hidden" class="form-control" id="id_proyecto" placeholder="Ingresa la descripción del proyecto" name="id_proyecto" required value="<?php echo ($id_proyecto); ?>">
                    </div>
                    <div class="form-group">
                        <label for="nombre">Nombre del empleado:</label>
                        <select id="id_empleado" name="id_empleado" class="form-control">
                            <?php
                            foreach ($consultarEmpleados as $combo) {
                                if ($combo->activo == 1) { ?>
                                    <option value="<?php echo ($combo->id_empleado); ?>"><?php echo ($combo->nombre); ?> <?php echo ($combo->ap_paterno); ?> <?php echo ($combo->ap_materno); ?></option>
                            <?php }
                            }
                            ?>
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary" id="btnEmpleado" onclick="modalEmpleado();">Guardar</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<div class="col-md-6">
<center>    
<div class="card" style="width: 18rem;">
  <a href="{{ route('detalle_Utilidad.mostrar',['id_proyecto' => $consultarProyecto[0]->id_proyecto]) }}"><img class="card-img-top" src="{{asset('/images/utilidad.jpg')}}" alt="Card image cap" onclick="cargar();"></a>
  <div class="card-body">
    <h5 class="card-title">Detalles</h5>
    <p class="card-text">Podrá visualizar el costo por hora invertido por cada trabajador, además de la utilidad o pérdida del proyecto.</p>
    <a title="ver Detalle" type="button" href="{{ route('detalle_Utilidad.mostrar',['id_proyecto' => $consultarProyecto[0]->id_proyecto]) }}" onclick="cargar();"><img src="{{asset('/images/ver-detalles.png')}}" >Ver detalles del proyecto</a>
       
   
  </div>
</div>
</center>
</div>


</div>

<script>
    function modalEmpleado() {
        $('#agregarEmpleado').modal('hide');
        $('#loading').modal('show');
        setTimeout(function() {
            $('#loading').modal('hide');
        }, 60000);
    }

    function modalLider() {
        $('#agregarLider').modal('hide');
        $('#loading').modal('show');
        setTimeout(function() {
            $('#loading').modal('hide');
        }, 60000);
    }

    function eliminarDetalleProyecto($id){
        var $id_proyecto = document.getElementById('id_proyecto').value;
        Swal.fire({
                title: 'Confirmación',
                text: "¿Desea eliminar este empleado del proyecto?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Aceptar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#content').html('<div class="loading" style="backgound: black;"><center><img src="{{asset('/images/cargar.gif')}}" alt="loading" /><center><br/>Un momento, por favor...</div>');
                    window.location.href = "{{ url('/eliminarDetalle/id/proyecto') }}".replace("id", $id).replace("proyecto", $id_proyecto);
                } else {
                    $('#content').html('<div class="loading" style="backgound: black;"><center><img src="{{asset('/images/cargar.gif')}}" alt="loading" /><center><br/>Un momento, por favor...</div>');
                    window.location.href = "/apsr/detalleProyecto/" + $id_proyecto;
                }
            })
    }
</script>


<link href="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/css/bootstrap4-toggle.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script src="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/js/bootstrap4-toggle.min.js"></script>
<script type="text/javascript" src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>
