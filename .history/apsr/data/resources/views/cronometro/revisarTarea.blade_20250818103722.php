@include('includes.headerEmpleado')

<?php
$baseAPSR = config('constants.baseAPSR');
$baseAPSRAPI = config('constants.baseAPRSAPI');

?>

<style type="text/css">
  .crono {
    margin-bottom: 10px;
  }

  .acciones {
    border: none;
  }
</style>

<?php
echo "ID Usuario: " . $idUsuario . "<br>";
echo "ID Filtro: " . $id_filtro . "<br>";
echo "Cantidad de clientes: " . (is_array($clientes) ? count($clientes) : 'No es array') . "<br>";
var_dump($clientes);
?>
<div class="container">
  <div class="row mt-3 mb-3">
    <div class="form-grup col-md-4">
        <label for="status">Estatus Revisión</label>
        <select id="status" class="form-control" onchange="filtro()" >
          <option disabled value="">Seleccione </option>
          <?php 
            
            foreach ($statusRevision as $status) {
              echo '<option value="'.$status->id_estatusRevision.'">'.$status->nombre.'</option>';
            }
            
          ?>
        </select>
      </div>
  </div>
  <p style= "color: #1E90FF;">*Para ver descripción de la tarea posicione el cursor sobre el nombre de la tarea</p>
  <div class="row">
    <div class="col-lg-12">
      <div class="table-responsive">
        <table id="example" class="table table-bordered dt-responsive nowrap" style="width:100%">
          <thead>
            <tr>
              <th>#</th>
              <th>Proyecto</th>
              <th>Tarea</th>
              
              <th>Empleado</th>
              <th>Estatus</th>
              <th style="display: none;">id_estatus</th>
              <th>Acciones</th>
              <th>Ver Detalle</th>
              <th>Terminar S/revisión</th>
              <th>Regresar Tarea/empleado</th>



            </tr>
          </thead>
          <tbody>
            <?php


            


            foreach ($clientes as $key) { ?>

              <?php
              $idStatus = $key->id_estatusRevision;
              $colorFila = "";
              $deshabilitadoPausa = "";
              $deshabilitadoPlay = "";
              $deshabilitadoFinaizado = "";
              $opacidadPuasa = "";
              $opacidadPlay = "";
              $opacidadFinalizado = "";
              $deshabilitadoFinalizarSR = "";
              $deshabilitadoRegresarEmpleado = "";
              //5 es para pndiente
              if ($idStatus == 5) {
                $colorFila = "#F5F5E2";
                $deshabilitadoPausa = "disabled";
                $opacidadPuasa = 0.2;
                $deshabilitadoRegresarEmpleado = "disabled";

                //1 es para en proceso

              }
              if ($idStatus == 1) {
                $colorFila = "#DDFED1";
                $deshabilitadoPlay = "disabled";
                $opacidadPlay = 0.2;
                $deshabilitadoFinalizarSR = "disabled";
                $deshabilitadoRegresarEmpleado = "disabled";
                //2 es para en terminado                      
              }
              if ($idStatus == 3) {
                $colorFila = "#FFBBBB";
                $deshabilitadoPausa = "disabled";
                $deshabilitadoPlay = "disabled";
                $opacidadPuasa = 0.2;
                $opacidadPlay = 0.2;
                $deshabilitadoRegresarEmpleado = "disabled";
                //3 es para en pausa
              }
              if ($idStatus == 2) {
                $colorFila = "#ECFAFF";
                $deshabilitadoPausa = "disabled";
                $opacidadPuasa = 0.2;
                $deshabilitadoFinalizarSR = "disabled";
                //el 4 es para cancelado               
              }
              if ($idStatus == 4) {
                $colorFila = "#D8D8D8";
                $deshabilitadoPausa = "disabled";
                $deshabilitadoPlay = "disabled";
                $opacidadPuasa = 0.2;
                $opacidadPlay = 0.2;
                $deshabilitadoRegresarEmpleado = "disabled";

                //el 6 es liberado por el lider de proyecto            
              }
              if ($idStatus == 6) {
                $colorFila = "#DECF9C";
                $deshabilitadoPausa = "disabled";
                $deshabilitadoPlay = "disabled";
                $opacidadPuasa = 0.2;
                $opacidadPlay = 0.2;
                $deshabilitadoFinalizarSR = "disabled";
                $deshabilitadoRegresarEmpleado = "disabled";
              }

              ?>


              <tr bgcolor="{{$colorFila}}">
                <td id="id_tarea{{$key->id_tarea}}"><?php echo ($key->id_tarea); ?></td>
                <td id="proyecto{{$key->id_tarea}}"><?php echo ($key->proyecto); ?></td>
                <td id="tareaNombre{{$key->id_tarea}}"><div title="{{$key->descripcion}}"><?php echo ($key->tareaNombre); ?></div></td>
                
                <td id="nombreEmpleado{{$key->id_tarea}}"><?php echo ($key->nombreEmpleado); ?></td>
                <td id="estatus{{$key->id_tarea}}"><strong><?php echo ($key->estatusRevision); ?></strong></td>
                <td id="idStatus{{$key->id_tarea}}" style="display: none;"><?php echo ($key->id_estatus); ?></td>



                <td>


                  <div class="buttonContainer">

                    <center>


                      <button class="acciones" id="iniciar_tarea{{$key->id_tarea}}" title="Iniciar Tarea" type="button" onclick="iniciarTareaRevision('{{$key->id_tarea}}')" {{$deshabilitadoPlay}}="true"><img src="{{asset('/images/video.png')}}" style="opacity: {{$opacidadPlay}}"></button>

                      <button class="acciones" id="pausar_tarea{{$key->id_tarea}}" title="Pausar Tarea" type="button" onclick="pausarTareaRevision('{{$key->id_tarea}}')" {{$deshabilitadoPausa}}="true"><img src="{{asset('/images/pausar.png')}}" style="opacity: {{$opacidadPuasa}}"></button>

                      <button class="acciones" id="tarea_completa{{$key->id_tarea}}" title="Finalizar Tarea" type="button" onclick="finalizarTareaRevision('{{$key->id_tarea}}')" {{$deshabilitadoPausa}}="true"><img src="{{asset('/images/tarea-completada.png')}}" style="opacity: {{$opacidadPuasa}}"></button>


                    </center>

                  </div>

                </td>
                <td>


                  <div class="buttonContainer">

                    <center>


                      <a title="ver Detalle" type="button" href="{{ route('detalle_Tarea.mostrar',['id_tarea' => $key->id_tarea]) }}"><img src="{{asset('/images/ver-detalles.png')}}"></a>


                    </center>
                  </div>
                </td>

                <td id="idFinalizar{{$key->id_tarea}}">
                  <center><button type="button" class="btn btn-success" onclick="finalizarTareaSinRevision('{{$key->id_tarea}}')" {{$deshabilitadoFinalizarSR}}="true">Finalizar</button></center>
                </td>

                <td id="idRegresar{{$key->id_tarea}}">
                  <center><button type="button" class="btn btn-info" onclick="RegresarTareaEmpleado('{{$key->id_tarea}}')" {{$deshabilitadoRegresarEmpleado}}="true">Enviar</button></center>
                </td>
              <?php } ?>



              </tr>
          </tbody>
          <tfoot>

          </tfoot>

        </table>
      </div>
    </div>
  </div>
</div>

<!-- Links para el estilo de las datatables -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.6/css/responsive.bootstrap4.min.css">

<script type="text/javascript">
  baseAPSR = "<?php echo $baseAPSR?>";
  $(document).ready(function() {
    $('#example').DataTable({
      language: {
                "lengthMenu": "Mostrar _MENU_ registros",
                "zeroRecords": "No se encontraron resultados",
                "info": "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
                "infoEmpty": "Mostrando registros del 0 al 0 de un total de 0 registros",
                "infoFiltered": "(filtrado de un total de _MAX_ registros)",
                "sSearch": "Buscar:",
                "oPaginate": {
                    "sFirst": "Primero",
                    "sLast": "Último",
                    "sNext": ">",
                    "sPrevious": "<"
                },
                "sProcessing": "Procesando...",
            }
    });
  });



  function iniciarTareaRevision(idtarea) {


    //document.getElementById("iniciar_tarea"+idtarea).disabled = true;             
    //document.getElementById("pausar_tarea"+idtarea).disabled = false;

    var variable = $('#idStatus' + idtarea).text();


    $.ajax({
      type: "GET",
      url: baseAPSR + "cronometroGuardarRevision/" + idtarea,
      dataType: "json",

      beforeSend: function() {

        $('#content').html('<div class="loading" style="backgound: black;"><center><img src="{{asset('/images/cargar.gif')}}" alt="loading" /><center><br/>Un momento, por favor...</div>');
      },
      success: function(response) {

        swal({
          title: "Correcto!",
          text: response.mensaje,
          icon: "success",
          button: "Aceptar!",
        }).then(() => {
          location.reload(true);
        });;


      },
      error: function() {

      }
    });


  }

  function pausarTareaRevision(idtarea) {




    $.ajax({
      type: "GET",
      url: baseAPSR + "cronometroActualizarRevision/" + idtarea + "/pausar",
      dataType: "json",

      beforeSend: function() {
        $('#content').html('<div class="loading" style="backgound: black;"><center><img src="{{asset('/images/cargar.gif')}}" alt="loading" /><center><br/>Un momento, por favor...</div>');

      },
      success: function(response) {


        swal({
          title: "Correcto!",
          text: response.mensaje,
          icon: "success",
          button: "Aceptar!",
        }).then(() => {
          location.reload(true);
        });



      },
      error: function() {

      }
    });


  }

  function finalizarTareaRevision(idtarea) {



    swal({
        title: "¿Estás seguro ?",
        text: "Seguro que deseas finalizar tarea",
        icon: "warning",
        buttons: true,
        dangerMode: true,
      })
      .then((willDelete) => {
        if (willDelete) {

          $.ajax({
            type: "GET",
            url: baseAPSR + "cronometroActualizarRevision/" + idtarea + "/finalizar",
            dataType: "json",

            beforeSend: function() {

              $('#content').html('<div class="loading" style="backgound: black;"><center><img src="{{asset('/images/cargar.gif')}}" alt="loading" /><center><br/>Un momento, por favor...</div>');


            },
            success: function(response) {


              swal({
                title: "Correcto!",
                text: response.mensaje,
                icon: "success",
                button: "Aceptar!",
              }).then(() => {
                location.reload(true);
              });


            },
            error: function() {

            }
          });




        } else {

          swal({
            title: "Correcto!",
            text: "No se ha finalizado la tarea, continua con tus actividades",
            icon: "success",
            button: "Aceptar!",
          }).then(() => {
            location.reload(true);
          });



        }
      });





  }

  function finalizarTareaSinRevision(idtarea) {



    swal({
        title: "¿Estás seguro ?",
        text: "Seguro que deseas finalizar tarea sin revisarla previamente",
        icon: "warning",
        buttons: true,
        dangerMode: true,
      })
      .then((willDelete) => {
        if (willDelete) {

          $.ajax({
            type: "GET",
            url: baseAPSR + "cronometroActualizarSinRevision/" + idtarea + "/finalizar",
            dataType: "json",

            beforeSend: function() {

              $('#content').html('<div class="loading" style="backgound: black;"><center><img src="{{asset('/images/cargar.gif')}}" alt="loading" /><center><br/>Un momento, por favor...</div>');



            },
            success: function(response) {


              swal({
                title: "Correcto!",
                text: response.mensaje,
                icon: "success",
                button: "Aceptar!",
              }).then(() => {
                location.reload(true);
              });


            },
            error: function() {

            }
          });




        } else {

          swal({
            title: "Correcto!",
            text: "No se ha finalizado la tarea, continua con tus actividades",
            icon: "success",
            button: "Aceptar!",
          }).then(() => {
            location.reload(true);
          });



        }
      });





  }

  function RegresarTareaEmpleado(idtarea) {



    swal({
        title: "¿Estás seguro ?",
        text: "Seguro que deseas enviar tarea al empleado",
        icon: "warning",
        buttons: true,
        dangerMode: true,
      })
      .then((willDelete) => {
        if (willDelete) {

          $.ajax({
            type: "GET",
            url: baseAPSR + "cronometroActualizarSinRevision/" + idtarea + "/regresar",
            dataType: "json",

            beforeSend: function() {

             $('#content').html('<div class="loading" style="backgound: black;"><center><img src="{{asset('/images/cargar.gif')}}" alt="loading" /><center><br/>Un momento, por favor...</div>');
            },
            success: function(response) {


              swal({
                title: "Correcto!",
                text: response.mensaje,
                icon: "success",
                button: "Aceptar!",
              }).then(() => {
                location.reload(true);
              });


            },
            error: function() {

            }
          });




        } else {

          swal({
            title: "Correcto!",
            text: "No se ha enviado la tarea, continua con tus actividades",
            icon: "success",
            button: "Aceptar!",
          }).then(() => {
            location.reload(true);
          });



        }
      });





  }








  function verDeatellaTarea($idtarea) {
    alert("id_tarea");


  }

  // Funcion para el filtro de información

  function filtro() {
    var idStatus = document.getElementById("status").value;
    var baseAPSR = "<?php echo $baseAPSR;?>";
    cargar();
    window.location.replace(baseAPSR+"tareasRevisar/"+idStatus);
    
  }

  function cargar() {
        $('#content').html(`
          <div class="loading" style="text-align:center; padding: 2rem;">
            <div class="spinner-border text-primary" role="status">
              <span class="sr-only">Cargando...</span>
            </div>
            <br/>
            <span style="font-weight: 500; color: var(--text-secondary); margin-top: 1rem; display: block;">Un momento, por favor...</span>
          </div>
        `);
      }

  function seleccionar () {
    $("#status option[value='<?php echo $id_filtro;?>']").attr("selected", true);
  }

  window.onload = seleccionar;
</script>

@include('includes.footer')